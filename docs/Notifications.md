# Notifications

When a user has warnings or notifications,
we don't directly want to disturb them while they are registering a client.

## Notification occurs after entering data

* A notification is shown with time of entry and a message.
* The validation message is defined by the validator (external process).
* The user is required to manually mark the notification as read or acted upon.

## Notification occurs when client is idle

* After x-time idle and no data entered checking for notifications starts.
  * When a user starts entering data, checking for notifications is reset.
* Handling of notification is as above.
