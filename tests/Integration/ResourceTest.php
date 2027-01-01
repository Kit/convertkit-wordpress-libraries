<?php

namespace Tests;

use lucatume\WPBrowser\TestCase\WPTestCase;

/**
 * Tests for the ConvertKit_Resource class.
 *
 * @since   1.3.1
 */
class ResourceTest extends WPTestCase
{
	/**
	 * The testing implementation.
	 *
	 * @var \IntegrationTester
	 */
	protected $tester;

	/**
	 * Holds the ConvertKit Resource class.
	 *
	 * @since   1.3.1
	 *
	 * @var     ConvertKit_Resource
	 */
	private $resource;

	/**
	 * Performs actions before each test.
	 *
	 * @since   1.3.1
	 */
	public function setUp(): void
	{
		parent::setUp();

		// Include class from /src to test.
		require_once 'src/class-convertkit-api-traits.php';
		require_once 'src/class-convertkit-api-v4.php';
		require_once 'src/class-convertkit-resource-v4.php';

		// Initialize the classes we want to test.
		$this->resource = new \ConvertKit_Resource_V4();
	}

	/**
	 * Performs actions after each test.
	 *
	 * @since   1.3.1
	 */
	public function tearDown(): void
	{
		// Destroy the classes we tested.
		unset($this->resource);

		parent::tearDown();
	}

	/**
	 * Tests that the get() function returns resources in alphabetical ascending order
	 * by default.
	 *
	 * @since   1.3.1
	 */
	public function testGet()
	{
		// Mock data from get().
		$this->mockData();

		// Call resource class' get() function.
		$result = $this->resource->get();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertEquals('A Name', reset($result)[ $this->resource->order_by ]);
		$this->assertEquals('Z Name', end($result)[ $this->resource->order_by ]);
	}

	/**
	 * Tests that the get() function returns resources in alphabetical ascending order
	 * when a valid order_by setting is defined.
	 *
	 * @since   1.3.1
	 */
	public function testGetWithValidOrderBy()
	{
		// Mock data from get().
		$this->mockData();

		// Define order_by = title.
		$this->resource->order_by = 'title';

		// Call resource class' get() function.
		$result = $this->resource->get();

		// Assert result is an array, and no error occured.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertEquals('A Name', reset($result)[ $this->resource->order_by ]);
		$this->assertEquals('Z Name', end($result)[ $this->resource->order_by ]);
	}

	/**
	 * Tests that the get() function returns resources in their original order
	 * when populated with Forms and an invalid order_by value is specified.
	 *
	 * @since   1.3.1
	 */
	public function testGetWithInvalidOrderBy()
	{
		// Mock data from get().
		$this->mockData();

		// Define order_by with an invalid value (i.e. an array key that does not exist).
		$this->resource->order_by = 'invalid_key';

		// Call resource class' get() function.
		$result = $this->resource->get();

		// Assert result is an array, and no error occured.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data has not changed.
		$this->assertNotEquals('A Name', reset($result)['name']);
		$this->assertNotEquals('Z Name', end($result)['name']);
	}

	/**
	 * Tests that the get() function returns resources in alphabetical descending order
	 * when a valid order_by setting is defined.
	 *
	 * @since   1.3.1
	 */
	public function testGetWithValidOrder()
	{
		// Mock data from get().
		$this->mockData();

		// Define order to be descending.
		$this->resource->order_by = 'name';
		$this->resource->order    = 'desc';

		// Call resource class' get() function.
		$result = $this->resource->get();

		// Assert result is an array, and no error occured.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data is in descending alphabetical order.
		$this->assertEquals('Z Name', reset($result)[ $this->resource->order_by ]);
		$this->assertEquals('A Name', end($result)[ $this->resource->order_by ]);
	}

	/**
	 * Tests that the get() function returns resources in date descending order
	 * when a valid order and order_by settings are defined.
	 *
	 * @since   1.3.1
	 */
	public function testGetWithValidOrderByAndOrder()
	{
		// Mock data from get().
		$this->mockData();

		// Define order to be descending.
		$this->resource->order_by = 'published_at';
		$this->resource->order    = 'desc';

		// Call resource class' get() function.
		$result = $this->resource->get();

		// Assert result is an array, and no error occured.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data is in descending alphabetical order.
		$this->assertEquals('2022-05-03T14:51:50.000Z', reset($result)['published_at']);
		$this->assertEquals('2022-01-24T00:00:00.000Z', end($result)['published_at']);
	}

	/**
	 * Tests that the get_by() function returns the matching resource when queried
	 * by name.
	 *
	 * @since   1.3.6
	 */
	public function testGetBy()
	{
		// Mock data from get().
		$this->mockData();

		// Call resource class' get_by() function.
		$result = $this->resource->get_by('name', 'Z Name');

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert one item was returned.
		$this->assertCount(1, $result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);

		// Assert resource is the one we requested.
		$this->assertEquals('Z Name', reset($result)[ $this->resource->order_by ]);
	}

	/**
	 * Tests that the get_by() function returns the matching resources when queried
	 * by multiple values.
	 *
	 * @since   1.3.6
	 */
	public function testGetByMultipleValues()
	{
		// Mock data from get().
		$this->mockData();

		// Call resource class' get_by() function.
		$result = $this->resource->get_by('name', [ 'A Name', 'Z Name' ]);

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert two items were returned.
		$this->assertCount(2, $result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey(array_key_first($this->resource->resources), $result);
		$this->assertArrayHasKey(array_key_last($this->resource->resources), $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertEquals('A Name', reset($result)[ $this->resource->order_by ]);
		$this->assertEquals('Z Name', end($result)[ $this->resource->order_by ]);
	}

	/**
	 * Tests that the get_by() function returns false when queried with invalid resource data.
	 *
	 * @since   2.1.6
	 */
	public function testGetByWithInvalidResourceData()
	{
		// Mock invalid resource data.
		$this->mockInvalidData();

		// Assert result is false.
		$this->assertFalse($this->resource->get_by('name', 'Z Name'));
	}

	/**
	 * Tests that the exist() function returns false when queried with invalid resource data.
	 *
	 * @since   2.1.6
	 */
	public function testExistWithInvalidResourceData()
	{
		// Mock invalid resource data.
		$this->mockInvalidData();

		// Assert result is false.
		$this->assertFalse($this->resource->exist());
	}

	/**
	 * Tests that the refresh() function for Forms returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshForms()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_forms';
		$this->resource->type          = 'forms';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_FORM_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Assert that any Creator Network or Creator Profile form is not included in the resultset.
		foreach ( $result as $formID => $form) {
			if ( array_key_exists('format', $form)) {
				$this->assertNotNull($form['format']);
			}

			$this->assertNotEquals($form['name'], 'Creator Network');
			$this->assertNotEquals($form['name'], 'Creator Profile');
		}

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_FORM_ID'], $resources);

		// Assert the legacy form is included in the data i.e. refreshing forms
		// did call both `get_forms` and `get_legacy_forms` methods.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_LEGACY_FORM_ID'], $resources);
		$this->assertArrayHasKey('embed_url', $resources[ $_ENV['CONVERTKIT_API_LEGACY_FORM_ID'] ]);
		$this->assertEquals('https://api.kit.com/api/v3/forms/' . $_ENV['CONVERTKIT_API_LEGACY_FORM_ID'] . '.html?api_key=' . $_ENV['CONVERTKIT_API_KEY'], $resources[ $_ENV['CONVERTKIT_API_LEGACY_FORM_ID'] ]['embed_url']);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Landing Pages returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshLandingPages()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_landing_pages';
		$this->resource->type          = 'landing_pages';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_LANDING_PAGE_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_LANDING_PAGE_ID'], $resources);

		// Assert the legacy landing page is included in the data i.e. refreshing landing pages
		// did call both `get_landing_pages` and `get_legacy_landing_pages` methods.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_LEGACY_LANDING_PAGE_ID'], $resources);
		$this->assertArrayHasKey('url', $resources[ $_ENV['CONVERTKIT_API_LEGACY_LANDING_PAGE_ID'] ]);
		$this->assertEquals('https://app.kit.com/landing_pages/' . $_ENV['CONVERTKIT_API_LEGACY_LANDING_PAGE_ID'], $resources[ $_ENV['CONVERTKIT_API_LEGACY_LANDING_PAGE_ID'] ]['url']);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Tags returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshTags()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_tags';
		$this->resource->type          = 'tags';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_TAG_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_TAG_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Custom Fields returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshCustomFields()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_custom_fields';
		$this->resource->type          = 'custom_fields';
		$this->resource->order_by      = 'label';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_CUSTOM_FIELD_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_CUSTOM_FIELD_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Sequences returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshSequences()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_sequences';
		$this->resource->type          = 'sequences';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_SEQUENCE_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_SEQUENCE_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Segments returns resources in an array, and that they are
	 * stored in the WordPress options table.
	 *
	 * @since   2.8.1
	 */
	public function testRefreshSegments()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_segments';
		$this->resource->type          = 'segments';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_SEGMENT_ID'], $result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_SEGMENT_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Products returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshProducts()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_products';
		$this->resource->type          = 'products';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_PRODUCT_ID'], $result);

		// Assert order of data is in ascending alphabetical order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_PRODUCT_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function for Posts returns resources in an array, and that they are
	 * in published descending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshPosts()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_posts';
		$this->resource->type          = 'posts';
		$this->resource->order_by      = 'published_at';
		$this->resource->order         = 'desc';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is an array.
		$this->assertIsArray($result);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_POST_ID'], $result);

		// Assert order of data is in descending published_at order.
		$this->assertResourcesSorted($result);

		// Confirm resources stored in WordPress options.
		$resources = get_option($this->resource->settings_name);

		// Assert result is an array.
		$this->assertIsArray($resources);

		// Assert array keys are preserved.
		$this->assertArrayHasKey($_ENV['CONVERTKIT_API_POST_ID'], $resources);

		// Delete resources.
		$this->resource->delete();

		// Confirm resources no longer stored in WordPress options.
		$this->assertFalse(get_option($this->resource->settings_name));
		$this->assertFalse(get_option($this->resource->settings_name . '_last_queried'));
	}

	/**
	 * Tests that the refresh() function returns resources in an array, and that they are
	 * in alphabetical ascending order by default.
	 *
	 * @since   2.0.0
	 */
	public function testRefreshWithInvalidType()
	{
		// Assign resource type and API.
		$this->resource->type = 'not-a-valid-resource-type';
		$this->resource->api  = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Call resource class' refresh() function.
		$result = $this->resource->refresh();

		// Assert result is a WP_Error.
		$this->assertInstanceOf(\WP_Error::class, $result);
		$this->assertEquals($result->get_error_code(), 'convertkit_resource_refresh_error');
		$this->assertEquals($result->get_error_message(), 'Resource type ' . $this->resource->type . ' is not supported in ConvertKit_Resource class.');
	}

	/**
	 * Tests that the refresh() function stores resources with 4 byte characters e.g. emoji encoded as HTML entities,
	 * when the options table uses the utf8 (3 byte) character set.
	 *
	 * @since   2.9.1
	 */
	public function testRefreshEncodesUnsupportedCharactersWhenOptionsTableIsUtf8()
	{
		// Assign resource type and API.
		$this->resource->settings_name = 'convertkit_resource_tags';
		$this->resource->type          = 'tags';
		$this->resource->api           = new \ConvertKit_API_V4(
			$_ENV['CONVERTKIT_OAUTH_CLIENT_ID'],
			$_ENV['CONVERTKIT_OAUTH_REDIRECT_URI'],
			$_ENV['CONVERTKIT_OAUTH_ACCESS_TOKEN'],
			$_ENV['CONVERTKIT_OAUTH_REFRESH_TOKEN']
		);

		// Refresh, with the options table reporting the utf8 character set and the API returning Tags with 4 byte characters.
		add_filter( 'pre_get_col_charset', array( $this, 'mockUtf8Charset' ) );
		add_filter( 'pre_http_request', array( $this, 'mockTagsResponse' ), 10, 3 );
		$this->resource->refresh();
		remove_filter( 'pre_http_request', array( $this, 'mockTagsResponse' ) );
		remove_filter( 'pre_get_col_charset', array( $this, 'mockUtf8Charset' ) );

		// Confirm the Tags were stored, with 4 byte characters encoded and other characters unchanged.
		$resources = get_option( $this->resource->settings_name );
		$this->assertEquals( 'Tag &#x1f7e2;', $resources[123]['name'] );
		$this->assertEquals( '&#x1d5d9;&#x1d5e5;&#x1d5d8;&#x1d5d8; Café ✓', $resources[124]['name'] );
		$this->assertSame( 124, $resources[124]['id'] );
	}

	/**
	 * Tests that the maybe_encode_unsupported_characters() function encodes 4 byte characters in every string value,
	 * including nested values, when the options table uses the utf8 (3 byte) character set.
	 *
	 * @since   2.9.1
	 */
	public function testMaybeEncodeUnsupportedCharactersWhenOptionsTableIsUtf8()
	{
		add_filter( 'pre_get_col_charset', array( $this, 'mockUtf8Charset' ) );
		$result = $this->resource->maybe_encode_unsupported_characters( $this->getResourcesWithUnsupportedCharacters() );
		remove_filter( 'pre_get_col_charset', array( $this, 'mockUtf8Charset' ) );

		$this->assertEquals( 'Form &#x1f7e2;', $result[1]['name'] );
		$this->assertEquals( '&#x1d5d9;&#x1d5e5;&#x1d5d8;&#x1d5d8; Café ✓', $result[2]['title'] );
		$this->assertEquals( '&#x1f389;', $result[2]['nested']['label'] );
		$this->assertSame( 2, $result[2]['id'] );
		$this->assertNull( $result[2]['published_at'] );
	}

	/**
	 * Tests that the maybe_encode_unsupported_characters() function doesn't change resources when the options
	 * table uses the utf8mb4 character set.
	 *
	 * @since   2.9.1
	 */
	public function testMaybeEncodeUnsupportedCharactersWhenOptionsTableIsUtf8mb4()
	{
		$resources = $this->getResourcesWithUnsupportedCharacters();

		add_filter( 'pre_get_col_charset', array( $this, 'mockUtf8mb4Charset' ) );
		$result = $this->resource->maybe_encode_unsupported_characters( $resources );
		remove_filter( 'pre_get_col_charset', array( $this, 'mockUtf8mb4Charset' ) );

		$this->assertSame( $resources, $result );
	}

	/**
	 * Returns resources containing 4 byte characters (an emoji and styled letters), and 2 and 3 byte characters.
	 *
	 * @since   2.9.1
	 *
	 * @return  array
	 */
	private function getResourcesWithUnsupportedCharacters()
	{
		return [
			1 => [
				'id'   => 1,
				'name' => 'Form 🟢',
			],
			2 => [
				'id'           => 2,
				'title'        => '𝗙𝗥𝗘𝗘 Café ✓',
				'published_at' => null,
				'nested'       => [
					'label' => '🎉',
				],
			],
		];
	}

	/**
	 * Returns the utf8 character set for the options table.
	 *
	 * @since   2.9.1
	 *
	 * @return  string
	 */
	public function mockUtf8Charset()
	{
		return 'utf8';
	}

	/**
	 * Returns the utf8mb4 character set for the options table.
	 *
	 * @since   2.9.1
	 *
	 * @return  string
	 */
	public function mockUtf8mb4Charset()
	{
		return 'utf8mb4';
	}

	/**
	 * Mocks the API response when fetching Tags, returning Tags with 4 byte characters in their names.
	 *
	 * @since   2.9.1
	 *
	 * @param   mixed  $response       HTTP Response.
	 * @param   array  $parsed_args    Request arguments.
	 * @param   string $url            Request URL.
	 * @return  mixed
	 */
	public function mockTagsResponse( $response, $parsed_args, $url )
	{
		// Only mock requests made to the /tags endpoint.
		if ( strpos( $url, 'https://api.kit.com/v4/tags' ) === false ) {
			return $response;
		}

		return [
			'headers'       => [],
			'body'          => wp_json_encode(
				[
					'tags'       => [
						[
							'id'         => 123,
							'name'       => 'Tag 🟢',
							'created_at' => '2026-01-01T00:00:00Z',
						],
						[
							'id'         => 124,
							'name'       => '𝗙𝗥𝗘𝗘 Café ✓',
							'created_at' => '2026-01-01T00:00:00Z',
						],
					],
					'pagination' => [
						'has_previous_page' => false,
						'has_next_page'     => false,
						'start_cursor'      => '',
						'end_cursor'        => '',
						'per_page'          => 100,
					],
				]
			),
			'response'      => [
				'code'    => 200,
				'message' => 'OK',
			],
			'cookies'       => [],
			'http_response' => null,
		];
	}

	/**
	 * Asserts that the given resources are sorted by the resource class' order_by and order properties,
	 * regardless of which resources exist on the Kit account.
	 *
	 * @since   2.8.0
	 *
	 * @param   array $resources  Resources.
	 */
	private function assertResourcesSorted($resources)
	{
		// Assert every resource has the order_by key.
		$values = array_column($resources, $this->resource->order_by);
		$this->assertCount(count($resources), $values);

		// Assert resources are in the expected order.
		$sorted = $values;
		usort($sorted, 'strcmp');
		if ($this->resource->order === 'desc') {
			$sorted = array_reverse($sorted);
		}
		$this->assertEquals($sorted, $values);
	}

	/**
	 * Defines an array of resources when mocking get() requests in tests.
	 *
	 * @since   2.0.0
	 */
	private function mockData()
	{
		// Mock the data that the resource class would receive from the WordPress options table
		// (and therefore the ConvertKit APIs) to perform tests on.
		$this->resource->resources = [
			2780977 => [
				'id'           => 2780977,
				'name'         => 'Z Name', // 'name' used by forms, landing pages, products, tags.
				'title'        => 'Z Name', // 'title' used by posts.
				'published_at' => '2022-01-24T00:00:00.000Z', // used by posts.
			],
			2765139 => [
				'id'           => 2765139,
				'name'         => 'A Name', // 'name' used by forms, landing pages, products, tags.
				'title'        => 'A Name', // 'title' used by posts.
				'published_at' => '2022-05-03T14:51:50.000Z', // used by posts.
			],
		];
	}

	/**
	 * Defines an array of resources when mocking resource data in tests,
	 * in a format stored in the WordPress Plugins prior to using these Libraries.
	 *
	 * @since   2.1.6
	 */
	private function mockInvalidData()
	{
		$this->resource->resources = [
			2780977 => 'Resource',
		];
	}
}
