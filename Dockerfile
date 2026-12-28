# syntax=docker/dockerfile:1
#
# ==============================================================================
#  bim-lpms : production image
# ------------------------------------------------------------------------------
#  One container runs everything, supervised by s6-overlay:
#    - nginx + php-fpm   (web, port 8080)
#    - horizon           (queue worker)
#    - schedule:work     (scheduler)
#
#  On container start (serversideup AUTORUN, before any service starts):
#    storage:link -> config / route / view / event cache
# ==============================================================================


# ==============================================================================
#  Stage 1 : vendor  (Composer dependencies, no dev)
# ==============================================================================
FROM serversideup/php:8.4-cli AS vendor

USER root
RUN install-php-extensions bcmath intl gd

WORKDIR /var/www/html

COPY composer.json composer.lock ./

RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --prefer-dist


# ==============================================================================
#  Stage 2 : assets  (Vite build)
# ==============================================================================
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json* ./
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi

COPY vite.config.js ./
COPY resources      ./resources

RUN npm run build


# ==============================================================================
#  Stage 3 : production runtime
# ==============================================================================
FROM serversideup/php:8.4-fpm-nginx AS production

# ------------------------------------------------------------------------------
#  Runtime configuration
# ------------------------------------------------------------------------------
ENV APP_ENV=production \
    APP_DEBUG=false \
    \
    PHP_OPCACHE_ENABLE=1 \
    PHP_OPCACHE_VALIDATE_TIMESTAMPS=0 \
    PHP_OPCACHE_MEMORY_CONSUMPTION=128 \
    PHP_MEMORY_LIMIT=256M \
    PHP_POST_MAX_SIZE=50M \
    PHP_UPLOAD_MAX_FILESIZE=50M \
    \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_STORAGE_LINK=true \
    AUTORUN_LARAVEL_CONFIG_CACHE=true \
    AUTORUN_LARAVEL_ROUTE_CACHE=true \
    AUTORUN_LARAVEL_VIEW_CACHE=true \
    AUTORUN_LARAVEL_EVENT_CACHE=true \
    AUTORUN_LARAVEL_MIGRATION=true \
    AUTORUN_LARAVEL_MIGRATION_FORCE=true

USER root

# ------------------------------------------------------------------------------
#  PHP extensions
# ------------------------------------------------------------------------------
RUN install-php-extensions bcmath intl gd

# ------------------------------------------------------------------------------
#  s6 service : horizon (queue worker)
# ------------------------------------------------------------------------------
COPY <<'EOF' /etc/s6-overlay/s6-rc.d/horizon/type
longrun
EOF

COPY --chmod=755 <<'EOF' /etc/s6-overlay/s6-rc.d/horizon/run
#!/command/with-contenv sh
cd /var/www/html
exec php artisan horizon
EOF

# ------------------------------------------------------------------------------
#  s6 service : scheduler
# ------------------------------------------------------------------------------
COPY <<'EOF' /etc/s6-overlay/s6-rc.d/scheduler/type
longrun
EOF

COPY --chmod=755 <<'EOF' /etc/s6-overlay/s6-rc.d/scheduler/run
#!/command/with-contenv sh
cd /var/www/html
exec php artisan schedule:work
EOF

# ------------------------------------------------------------------------------
#  Register services. They wait for php-fpm, which itself waits for the
#  AUTORUN steps, so workers start after caches are prepared.
# ------------------------------------------------------------------------------
RUN for svc in horizon scheduler; do \
        mkdir -p /etc/s6-overlay/s6-rc.d/${svc}/dependencies.d \
     && touch   /etc/s6-overlay/s6-rc.d/${svc}/dependencies.d/base \
     && touch   /etc/s6-overlay/s6-rc.d/${svc}/dependencies.d/php-fpm \
     && touch   /etc/s6-overlay/user-bundles.d/user/contents.d/${svc}; \
    done

# ------------------------------------------------------------------------------
#  Application code
# ------------------------------------------------------------------------------
WORKDIR /var/www/html

COPY --chown=www-data:www-data --from=vendor /var/www/html/vendor ./vendor
COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build

RUN composer dump-autoload --no-dev --optimize --no-interaction \
 && mkdir -p storage/framework/cache \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs \
             bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache vendor \
 && chmod -R 775 storage bootstrap/cache

# ------------------------------------------------------------------------------
#  Run as non-root
# ------------------------------------------------------------------------------
USER www-data

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=10s --start-period=90s --retries=3 \
    CMD curl -fsS http://localhost:8080/up || exit 1
