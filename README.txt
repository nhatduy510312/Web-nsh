FILES TO DEPLOY
===============

Copy the files in this folder over the matching paths on the server:

  .htaccess
  calculate.php
  config.php
  export_pdf.php
  inc/share.php

Before deploying config.php, set these server environment variables if the
database is needed: NSH_DB_HOST, NSH_DB_USER, NSH_DB_PASSWORD, NSH_DB_NAME.
Use a dedicated least-privilege database account, never MySQL root.

Requirements:
  - Apache mod_headers should be enabled.
  - wkhtmltopdf 0.12.6+ is required for --disable-local-file-access. Upgrade
    an older version; do not restore --enable-local-file-access.

After upload, test a normal calculation and PDF export. JavaScript is disabled
only in the PDF renderer; the report remains server-rendered.
