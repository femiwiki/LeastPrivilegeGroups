<?php

namespace MediaWiki\Extension\LeastPrivilegeGroups\Tests\Unit;

use MediaWiki\Extension\LeastPrivilegeGroups\Registration;
use MediaWikiUnitTestCase;

/**
 * @covers \MediaWiki\Extension\LeastPrivilegeGroups\Registration
 */
class RegistrationTest extends MediaWikiUnitTestCase {

	private const GLOBALS = [
		'wgLeastPrivilegeGroupsEmptiedGroups',
		'wgGroupPermissions',
		'wgAddGroups',
		'wgRemoveGroups',
		'wgGroupsAddToSelf',
		'wgGroupsRemoveFromSelf',
	];

	private array $saved = [];

	protected function setUp(): void {
		parent::setUp();
		foreach ( self::GLOBALS as $name ) {
			$this->saved[$name] = $GLOBALS[$name] ?? null;
		}
	}

	protected function tearDown(): void {
		foreach ( $this->saved as $name => $value ) {
			$GLOBALS[$name] = $value;
		}
		parent::tearDown();
	}

	public function testEmptiesOnlyTheConfiguredGroups(): void {
		$GLOBALS['wgLeastPrivilegeGroupsEmptiedGroups'] = [ 'sysop', 'bureaucrat' ];
		$GLOBALS['wgGroupPermissions'] = [
			'sysop' => [ 'delete' => true, 'editwidgets' => true ],
			'bureaucrat' => [ 'userrights' => true ],
			'deleter' => [ 'delete' => true ],
		];
		$GLOBALS['wgAddGroups'] = [ 'sysop' => [ 'editor' ], 'patroller' => [ 'editor' ] ];
		$GLOBALS['wgRemoveGroups'] = [ 'sysop' => [ 'editor' ] ];
		$GLOBALS['wgGroupsAddToSelf'] = [ 'bureaucrat' => [ 'sysop' ] ];
		$GLOBALS['wgGroupsRemoveFromSelf'] = [];

		Registration::onRegistration();

		$this->assertSame( [ 'deleter' => [ 'delete' => true ] ], $GLOBALS['wgGroupPermissions'] );
		$this->assertSame( [ 'patroller' => [ 'editor' ] ], $GLOBALS['wgAddGroups'] );
		$this->assertSame( [], $GLOBALS['wgRemoveGroups'] );
		$this->assertSame( [], $GLOBALS['wgGroupsAddToSelf'] );
	}
}
