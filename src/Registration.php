<?php

namespace MediaWiki\Extension\LeastPrivilegeGroups;

class Registration {

	/**
	 * Callbacks run after every extension has added its rights, so this also takes
	 * away the rights an extension gives sysop by default.
	 */
	public static function onRegistration(): void {
		foreach ( $GLOBALS['wgLeastPrivilegeGroupsEmptiedGroups'] as $group ) {
			unset(
				$GLOBALS['wgGroupPermissions'][$group],
				$GLOBALS['wgAddGroups'][$group],
				$GLOBALS['wgRemoveGroups'][$group],
				$GLOBALS['wgGroupsAddToSelf'][$group],
				$GLOBALS['wgGroupsRemoveFromSelf'][$group]
			);
		}
	}
}
