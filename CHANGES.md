# Changes

Unofficial update of Enthusiast [Robotess Fork] 1.0.6 (Beta), which targeted PHP 7.4. The starting
point was a copy of that version uploaded to GitHub in June 2023. Modified 2027-01-01.

Tested on PHP 8.6.1 and 8.3, with MySQL 8.0 and MariaDB 10.11.

The `samplecollective` folder was replaced by a small ready-to-use site (`collective`), and
`samplefl` was renamed to `fanlisting`.

## PHP compatibility

- Error handler: removed the 5th argument PHP 8 no longer passes (any notice or warning used to
  crash the page), fixed detection of `@`, deprecations are logged and never shown to visitors.
- Database connections return `''` instead of `NULL`, because passing `NULL` to string functions
  is deprecated.
- Code relying on numbers from the database being strings was adjusted (PDO returns integers now).
- Divisions by zero are guarded (fatal since PHP 8.0).
- Malformed anti-spam fields in the join, update and delete forms give "Please try again"
  instead of a fatal error.
- A listing whose database cannot be reached is skipped in the collective statistics again.
- Replaced `trigger_error(..., E_USER_ERROR)` and other deprecated syntax.
- Updated bundled PEAR 1.10.19 and Mail 2.0.0; added Net_SMTP 1.12.3, Net_Socket 1.2.2 and
  Auth_SASL 1.2.0. Local edits to these are marked `[Enthusiast]`.

## Bugs fixed along the way

- Security: values in the address of the member list page went into an SQL query unescaped
  (`show_sort.php`).
- SMTP and Sendmail settings were never applied.
- Emails to affiliates did not fill in the affiliate's details.
- Editing or deleting a listing affiliate's image used the collective affiliate with the same ID.
- Adding a joined listing together with an image erased its description and comments.
- Deleting an owned listing did not delete its image.
- Editing and searching members used the wrong database if a listing has its own.
- Members could not update their details when the country field is disabled.
- New installations failed on databases that use `utf8mb4` by default.
