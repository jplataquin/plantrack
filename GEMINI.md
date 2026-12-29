# Project Instructions

## Git & Repository Operations

### Pushing Changes to Remote
When pushing commits to GitHub in this environment:
- The Linux/WSL user environment stores credentials in `~/.git-credentials` using the `store` credential helper.
- Non-interactive subshell runs often clear or omit interactive credential prompting (`credential.helper=`).
- Always pass `-c credential.helper=store` when executing `git push`:
  ```bash
  # Push current branch directly to remote main:
  git -c credential.helper=store push origin HEAD:main

  # Push to master tracking branch:
  git -c credential.helper=store push origin master
  ```

## Testing & Quality Assurance
- Do NOT run the overall test suite (`php artisan test`) when changes are made.
- Only perform targeted testing for the specific features, controllers, or test classes modified (e.g., `php artisan test --filter=SpecificTest` or `php artisan test tests/Feature/SpecificTest.php`).
