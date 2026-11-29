# Suggested commit sequence

Run commits as you actually complete and review each stage; do not backdate or fabricate history.
```bash
git init
git add README.md ASSUMPTIONS.md ARCHITECTURE.md AI_LOG.md TEST_PLAN.md .env.example .gitignore
git commit -m "docs: plan Momento guest wall"
git add database config
git commit -m "feat: add MariaDB schema and connection"
git add index.php assets/style.css assets/upload.js
git commit -m "feat: build guest upload experience"
git add upload.php uploads
git commit -m "feat: validate and store consented photos"
git add api slideshow.php assets/slideshow.js
git commit -m "feat: add live memory wall slideshow"
git add admin
git commit -m "feat: add admin photo moderation"
git add TEST_PLAN.md AI_LOG.md
git commit -m "test: document validation and AI review"
```
