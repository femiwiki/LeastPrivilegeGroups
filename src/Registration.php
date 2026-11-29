<?php

namespace MediaWiki\Extension\LeastPrivilegeGroups;

class Registration {

	/**
	 * Callbacks run after every extension has added its rights, so this also moves
	 * the rights an extension gives sysop by default.
	 */
	public static function onRegistration(): void {
		$emptied = $GLOBALS['wgLeastPrivilegeGroupsEmptiedGroups'];
		$changer = $GLOBALS['wgLeastPrivilegeGroupsGroupChanger'];

		$held = [];
		$add = [];
		$remove = [];
		foreach ( $emptied as $group ) {
			$held += array_filter( $GLOBALS['wgGroupPermissions'][$group] ?? [] );
			$add = array_merge( $add, self::groups( $GLOBALS['wgAddGroups'][$group] ?? [] ) );
			$remove = array_merge( $remove, self::groups( $GLOBALS['wgRemoveGroups'][$group] ?? [] ) );
			unset(
				$GLOBALS['wgGroupPermissions'][$group],
				$GLOBALS['wgAddGroups'][$group],
				$GLOBALS['wgRemoveGroups'][$group],
				$GLOBALS['wgGroupsAddToSelf'][$group],
				$GLOBALS['wgGroupsRemoveFromSelf'][$group]
			);
		}

		foreach ( $GLOBALS['wgLeastPrivilegeGroupsGroups'] as $group => $rights ) {
			foreach ( $rights as $right ) {
				if ( isset( $held[$right] ) ) {
					$GLOBALS['wgGroupPermissions'][$group][$right] = true;
				}
			}
		}

		if ( $changer !== null ) {
			$add = array_values( array_diff( array_unique( $add ), $emptied ) );
			$remove = array_values( array_diff( array_unique( $remove ), $emptied ) );
			if ( $add ) {
				$GLOBALS['wgAddGroups'][$changer] = array_merge(
					$GLOBALS['wgAddGroups'][$changer] ?? [], $add
				);
			}
			if ( $remove ) {
				$GLOBALS['wgRemoveGroups'][$changer] = array_merge(
					$GLOBALS['wgRemoveGroups'][$changer] ?? [], $remove
				);
			}
		}
	}

	/**
	 * @param array|bool $config A $wgAddGroups or $wgRemoveGroups value
	 * @return string[]
	 */
	private static function groups( $config ): array {
		if ( !is_array( $config ) ) {
			return [];
		}
		$groups = [];
		foreach ( $config as $key => $value ) {
			if ( is_int( $key ) ) {
				$groups[] = $value;
			} elseif ( $value ) {
				$groups[] = $key;
			}
		}
		return $groups;
	}
}
