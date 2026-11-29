# Assumptions
1. Mobile number (normalized to 8–15 digits) is the unique returning-visitor key; it is not OTP verified.
2. A returning number reuses the existing visitor row and updates its display name; previous photos remain.
3. Public display requires an explicit consent checkbox; the uploader confirms they have permission for people shown.
4. Only JPEG, PNG and WEBP are accepted.
5. Maximum 5 MB per image and 10 images per request.
6. Each image displays for 5 seconds; the browser checks for new photos every 3 seconds.
7. Photos display oldest first.
8. Each upload is handled in a separate PHP request and database transaction; unique mobile constraint and random file names prevent duplicate profiles and filename collisions.
9. Admin can delete individual photos; no automatic retention period was specified.
10. TV/computer runs the slideshow URL in a browser connected to the same server.
11. Files are stored locally in `uploads/`; production should use managed object storage and backups.
12. Default DB port is 3307 for common WAMP MariaDB setups; it must be changed if the selected database listens elsewhere.
13. No deployment provider was specified, so no public URL is included.
