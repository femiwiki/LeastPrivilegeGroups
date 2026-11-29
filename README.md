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
| `deleter` | delete, bigdelete, undelete, nuke, mergehistory, suppressredirect, browsearchive, deletedhistory, deletedtext |
| `importer` | import, importupload |
| `blocker` | block, blockemail, unblockself, disableaccount |
| `protector` | protect, editprotected, stablesettings, movestable, tboverride, titleblacklistlog |
| `renamer` | renameuser, override-antispoof |
| `message-editor` | editinterface |
| `json-editor` | editsitejson, edituserjson |
| `interwiki-editor` | interwiki |
| `tag-manager` | managechangetags, deletechangetags |
| `oath-admin` | oathauth-disable-for-user, oathauth-recover-for-user, oathauth-verify-user, oathauth-view-log |
| `patroller` | patrol, autopatrol, review, autoreview, unwatchedpages; adds and removes `editor` and `autoreview` |
| `rollbacker` | rollback |
| `abusefilter` | abusefilter-modify, abusefilter-modify-restricted, abusefilter-revert, abusefilter-view-private, abusefilter-log-private, abusefilter-modify-blocked-external-domains, abusefilter-log-detail, abusefilter-access-protected-vars, abusefilter-protected-vars-log |
| `text-replacer` | replacetext |
| `mentor-manager` | setmentor, managementors |
| `newsletter-manager` | newsletter-create, newsletter-delete, newsletter-manage, newsletter-restore |

A group gets a right only if `sysop` or `bureaucrat` had it, so rights of
extensions that aren't installed go nowhere, and a group left with no rights
doesn't exist. Site JavaScript and CSS stay with core's `interface-admin`.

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

- `$wgLeastPrivilegeGroupsEmptiedGroups` (default `[ 'sysop', 'bureaucrat' ]`):
  the groups that lose their rights and the groups they can add or remove.
  Members stay in them but get nothing from them.
- `$wgLeastPrivilegeGroupsGroups`: the table above, as group name to rights.
- `$wgLeastPrivilegeGroupsGroupChanger` (default `'patroller'`): the group that
  takes over the groups the emptied groups could add or remove (for example
  FlaggedRevs' `editor`). `null` drops them.

The extension does this in its registration callback, which runs after every
extension has added its rights, so rights an extension gives `sysop` by default
move too. A right that no group in the table takes goes nowhere. Give it to a
group with `$wgGroupPermissions` as usual.
