
# Manual Test Plan

## Test execution details
- Environment: Local WAMP
- Browser: Google Chrome
- Result: All 11 manual tests passed.

| Test | Expected result | Result |
|---|---|---|
| Upload one valid image | One visitor/photo record created | Passed |
| Upload three images | All three appear in API and rotate on TV | Passed |
| Missing consent | Request rejected | Passed |
| Text file renamed .jpg | Server rejects it | Passed |
| Image over 5 MB | Server rejects it | Passed |
| Select 11 files | Request rejected | Passed |
| Reuse same mobile number | Same visitor ID; previous photos retained | Passed |
| Same name, different mobile | Separate visitor records | Passed |
| Upload while slideshow open | New image joins without page reload | Passed |
| Two simultaneous uploads | Both complete without filename collision | Passed |
| Admin deletes image | DB row and image file removed | Passed |

## Test Evidence
Screenshots or notes for successful upload, API response with at least three photos, slideshow images, rejected invalid upload and admin deletion.
