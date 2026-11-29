# Architecture

## Stack choice
PHP + PDO provides server-side validation and prepared SQL statements; MySQL/MariaDB stores guest and photo records; vanilla JavaScript Fetch handles uploads and live wall polling; CSS provides a responsive guest form and full-screen display.

## Flow diagram
```mermaid
flowchart TD
 G[Guest browser] -->|Name, mobile, photos, consent| U[upload.php]
 U --> V{Validate session, consent, size, MIME, image}
 V -->|Valid| D[(MySQL / MariaDB)]
 U --> F[(uploads folder)]
 T[TV browser] -->|Poll every 3 seconds| A[api/slideshow.php]
 A --> D
 A -->|Consented photo URLs| T
 T --> F
 M[Admin] -->|Login and delete| D
 M --> F
```

## Data model
```mermaid
erDiagram
 VISITORS ||--o{ PHOTOS : uploads
 VISITORS { bigint id PK varchar name varchar phone UK }
 PHOTOS { bigint id PK bigint visitor_id FK varchar file_name varchar mime_type int file_size boolean consent_public }
```

## Slideshow correctness
The slideshow uses independent timers: 5-second rotation and 3-second refresh. During refresh it preserves the currently displayed photo by ID; new photos join the list without resetting the rotation timer.
