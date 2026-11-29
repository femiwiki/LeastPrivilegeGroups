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
		'wgLeastPrivilegeGroupsGroups',
		'wgLeastPrivilegeGroupsGroupChanger',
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

	public function testMovesHeldRightsAndEmptiesTheGroups(): void {
		$GLOBALS['wgLeastPrivilegeGroupsEmptiedGroups'] = [ 'sysop', 'bureaucrat' ];
		$GLOBALS['wgLeastPrivilegeGroupsGroups'] = [
			'deleter' => [ 'delete', 'nuke' ],
			'rights-manager' => [ 'userrights' ],
			'newsletter-manager' => [ 'newsletter-create' ],
		];
		$GLOBALS['wgLeastPrivilegeGroupsGroupChanger'] = 'patroller';
		$GLOBALS['wgGroupPermissions'] = [
			'sysop' => [ 'delete' => true, 'nuke' => false, 'editwidgets' => true ],
			'bureaucrat' => [ 'userrights' => true ],
			'user' => [ 'edit' => true ],
		];
		$GLOBALS['wgAddGroups'] = [
			'sysop' => [ 'editor', 'upwizcampeditors' => false ],
			'bureaucrat' => [ 'sysop', 'bot' ],
		];
		$GLOBALS['wgRemoveGroups'] = [ 'sysop' => [ 'editor' ] ];
		$GLOBALS['wgGroupsAddToSelf'] = [ 'bureaucrat' => [ 'sysop' ] ];
		$GLOBALS['wgGroupsRemoveFromSelf'] = [];

		Registration::onRegistration();

		$this->assertSame( [
			'user' => [ 'edit' => true ],
			'deleter' => [ 'delete' => true ],
			'rights-manager' => [ 'userrights' => true ],
		], $GLOBALS['wgGroupPermissions'] );
		$this->assertSame( [ 'patroller' => [ 'editor', 'bot' ] ], $GLOBALS['wgAddGroups'] );
		$this->assertSame( [ 'patroller' => [ 'editor' ] ], $GLOBALS['wgRemoveGroups'] );
		$this->assertSame( [], $GLOBALS['wgGroupsAddToSelf'] );
	}
}
