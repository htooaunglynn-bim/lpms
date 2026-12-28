# Mobile announcement notifications

Staff creation of a published announcement and transitions to published request
customer delivery. Staff-created scheduled announcements are delivered when
`published_at` is due by `announcements:notify`, scheduled every minute. The
announcement must be active and unexpired. Existing records are not broadcast
automatically. Central writes retain their existing operator notification rules.

Recipients must be active, have access to their account and belong to a selected
announcement tier. An empty tier selection currently makes the announcement
invisible to mobile customers. Customer notification preferences and the event's
active and channel settings apply. In-app delivery works without a device token.
Push requires an active device token, enabled FCM and a working notification queue.
Push previews are shortened; the detail endpoint returns the full content.

The `announcement_promotion` event includes translated content. Its redirect is
`type: announcement_detail`, `source: announcement`, `resource_id` the numeric
announcement ID, `method: GET`, and `route: /api/v1/customer/announcements/{id}`.
The persisted processing timestamp prevents repeat broadcasts when the worker runs
again or staff edits the same announcement. Delivery transport failures are logged
by the notification system. A processed timestamp records dispatch processing,
and does not guarantee device receipt.

Apply tenant migrations before enabling the scheduler. The migration upgrades the
legacy default event and templates while preserving customized settings. Review
custom event configuration in Central if delivery remains disabled.
