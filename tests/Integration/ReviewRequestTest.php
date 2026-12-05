<?php

namespace Tests;

use lucatume\WPBrowser\TestCase\WPAjaxTestCase;

/**
 * Tests for the ConvertKit_Review_Request class.
 *
 * @since   2.9.0
 */
class ReviewRequestTest extends WPAjaxTestCase
{
	/**
	 * The testing implementation.
	 *
	 * @var \IntegrationTester
	 */
	protected $tester;

	/**
	 * Holds the ConvertKit Review Request class.
	 *
	 * @since   2.9.0
	 *
	 * @var     \ConvertKit_Review_Request
	 */
	private $review_request;

	/**
	 * Performs actions before each test.
	 *
	 * @since   2.9.0
	 */
	public function setUp(): void
	{
		parent::setUp();

		// Include class from /src to test.
		require_once 'src/class-convertkit-review-request.php';

		// Initialize the class we want to test.
		$this->review_request = new \ConvertKit_Review_Request( 'Kit', 'convertkit', '' );
	}

	/**
	 * Performs actions after each test.
	 *
	 * @since   2.9.0
	 */
	public function tearDown(): void
	{
		// Destroy the class we tested.
		unset($this->review_request);

		parent::tearDown();
	}

	/**
	 * Test that the review request notification includes a nonce that's valid for dismissing the review.
	 *
	 * @since   2.9.0
	 */
	public function testReviewRequestIncludesNonce()
	{
		$this->_setRole('administrator');

		// Request a review that's ready to display.
		update_option('convertkit-review-request', time() - 1);

		// Capture the review request notification output.
		ob_start();
		$this->review_request->maybe_display_review_request();
		$output = ob_get_clean();

		// Assert the nonce is included and valid.
		$this->assertMatchesRegularExpression("/nonce: '([a-f0-9]+)'/", $output);
		preg_match("/nonce: '([a-f0-9]+)'/", $output, $matches);
		$this->assertEquals(1, wp_verify_nonce($matches[1], 'convertkit-dismiss-review'));
	}

	/**
	 * Test that the review request is dismissed when an administrator dismisses it with a valid nonce.
	 *
	 * @since   2.9.0
	 */
	public function testDismissReview()
	{
		$this->_setRole('administrator');
		$_POST['nonce'] = wp_create_nonce('convertkit-dismiss-review');

		try {
			$this->_handleAjax('convertkit_dismiss_review');
			$this->fail('Expected the AJAX request to end.');
		} catch (\WPAjaxDieContinueException $e) {
			// Expected; the request ended after sending a JSON response.
			unset($e);
		}

		// Assert success and the review request was dismissed.
		$response = json_decode($this->_last_response, true);
		$this->assertTrue($response['success']);
		$this->assertEquals(1, $this->review_request->dismissed_review());
	}

	/**
	 * Test that the review request is not dismissed when no nonce is specified.
	 *
	 * @since   2.9.0
	 */
	public function testDismissReviewWithNoNonce()
	{
		$this->_setRole('administrator');

		try {
			$this->_handleAjax('convertkit_dismiss_review');
			$this->fail('Expected the AJAX request to end.');
		} catch (\WPAjaxDieStopException $e) {
			$this->assertEquals('-1', $e->getMessage());
		}

		// Assert the review request was not dismissed.
		$this->assertFalse($this->review_request->dismissed_review());
	}

	/**
	 * Test that the review request is not dismissed when an invalid nonce is specified.
	 *
	 * @since   2.9.0
	 */
	public function testDismissReviewWithInvalidNonce()
	{
		$this->_setRole('administrator');
		$_POST['nonce'] = 'invalid';

		try {
			$this->_handleAjax('convertkit_dismiss_review');
			$this->fail('Expected the AJAX request to end.');
		} catch (\WPAjaxDieStopException $e) {
			$this->assertEquals('-1', $e->getMessage());
		}

		// Assert the review request was not dismissed.
		$this->assertFalse($this->review_request->dismissed_review());
	}

	/**
	 * Test that the review request is not dismissed when a user without the activate_plugins
	 * capability dismisses it with a valid nonce.
	 *
	 * @since   2.9.0
	 */
	public function testDismissReviewWithoutCapability()
	{
		$this->_setRole('subscriber');
		$_POST['nonce'] = wp_create_nonce('convertkit-dismiss-review');

		try {
			$this->_handleAjax('convertkit_dismiss_review');
			$this->fail('Expected the AJAX request to end.');
		} catch (\WPAjaxDieContinueException $e) {
			// Expected; the request ended after sending a JSON response.
			unset($e);
		}

		// Assert an error and the review request was not dismissed.
		$response = json_decode($this->_last_response, true);
		$this->assertFalse($response['success']);
		$this->assertFalse($this->review_request->dismissed_review());
	}

	/**
	 * Test that calling dismiss_review() directly, outside of an AJAX request, dismisses the review request.
	 *
	 * @since   2.9.0
	 */
	public function testDismissReviewOutsideAJAX()
	{
		remove_filter('wp_doing_ajax', '__return_true');

		$this->review_request->dismiss_review();

		// Assert the review request was dismissed.
		$this->assertEquals(1, $this->review_request->dismissed_review());
	}
}
