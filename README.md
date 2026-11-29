# LeastPrivilegeGroups

A MediaWiki extension that splits the rights of `sysop` and `bureaucrat` into
small user groups named after their jobs, such as `deleter` and `blocker`, and
then takes every right away from `sysop` and `bureaucrat`.

## Installation

```php
wfLoadExtension( 'LeastPrivilegeGroups' );
```

Once it loads, `bureaucrat` can no longer change user groups, so put yourself
in `rights-manager` right away:

```sh
php maintenance/run.php createAndPromote --force --custom-groups rights-manager <your user name>
```
