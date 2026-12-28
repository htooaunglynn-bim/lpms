# Image uploads

Promotional types accept static sanitized SVG, PNG, JPEG, WebP or a single PNG-frame ICO (2 MiB, raster up to 2048 pixels per side). Tenant promotional images accept JPEG, PNG and WebP up to 5 MiB. See [promotional media](../promotional-types.md).

Other image validation has no application-level file-size, width, height, dimension
or aspect-ratio limit. HTTP server and PHP upload limits still apply.

Supported formats remain specific to each endpoint. Content and identity
images accept JPEG, PNG and WebP. Tier artwork and Global Profile cover and
logo uploads also accept GIF, BMP, AVIF and SVG. SVG artwork is sanitized,
including removal of remote references. Authentication and tenant permissions
remain unchanged.

Report attachments accept JPEG, PNG, WebP, PDF, MP4 and MOV. Images have no
application size limit. Each non-image attachment remains limited to 10 MiB,
and a report accepts up to 10 attachments. PDF document and spreadsheet import
limits remain in effect on their respective endpoints.

For Global Profile multipart examples and publication behavior, see
[Global Profile](tenant-global-profile.md).
