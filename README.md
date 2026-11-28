# LeastPrivilegeGroups

A MediaWiki extension that splits the rights of `sysop` and `bureaucrat` into
small user groups named after their jobs, and then takes every right away
from `sysop` and `bureaucrat`.

`sysop` holds dozens of rights under one name, and extensions keep adding
theirs to it by default. With this extension, a wiki gives each person only the
jobs they do, and a new extension's default rights for `sysop` go to nobody
until the wiki gives them to a group.

## Groups

| Group | Rights |
| --- | --- |
| `rights-manager` | userrights |
| `deleter` | delete, bigdelete, undelete, nuke, mergehistory, suppressredirect |
| `blocker` | block, blockemail, unblockself, disableaccount |
| `protector` | protect, editprotected, stablesettings, movestable, tboverride, titleblacklistlog |
| `renamer` | renameuser, override-antispoof |
| `site-config` | editinterface, editsitejson, edituserjson, interwiki, managechangetags, deletechangetags |
| `oath-admin` | oathauth-disable-for-user, oathauth-recover-for-user, oathauth-verify-user, oathauth-view-log |
| `patroller` | patrol, autopatrol, review, autoreview, unwatchedpages; adds and removes `editor` and `autoreview` |
| `rollbacker` | rollback |
| `abusefilter` | abusefilter-modify, abusefilter-modify-restricted, abusefilter-revert, abusefilter-view-private, abusefilter-log-private, abusefilter-modify-blocked-external-domains |
| `replacer` | replacetext |
| `mentor-manager` | setmentor, managementors |
| `newsletter-manager` | newsletter-create, newsletter-delete, newsletter-manage, newsletter-restore |

Site JavaScript and CSS stay with core's `interface-admin`. Rights from
extensions that aren't installed do nothing.

## Installation

```php
wfLoadExtension( 'LeastPrivilegeGroups' );
```

Once it loads, `bureaucrat` can't change user groups any more, so right after
you enable it, put yourself in `rights-manager` with

```sh
php maintenance/run.php createAndPromote --force --custom-groups rights-manager <your user name>
```

## Configuration

`$wgLeastPrivilegeGroupsEmptiedGroups` (default `[ 'sysop', 'bureaucrat' ]`)
lists the groups that lose their rights and the groups they can add or remove.
The extension takes them away in its registration callback, which runs after
every extension has added its rights, so rights an extension adds to `sysop` by
default are taken away too. Members stay in these groups but get nothing from
them.

Change the rights of the new groups with `$wgGroupPermissions` as usual.
