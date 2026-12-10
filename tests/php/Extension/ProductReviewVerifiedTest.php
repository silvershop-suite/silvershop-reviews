<?php

declare(strict_types=1);

namespace SilverShop\Reviews\Tests\Extension;

use PHPUnit\Framework\Attributes\DataProvider;
use SilverShop\Model\Order;
use SilverShop\Page\Product;
use SilverShop\Page\ProductController;
use SilverShop\Reviews\Form\ReviewForm;
use SilverShop\Reviews\Model\Review;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\Session;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\Security\Member;

/**
 * Who gets "verified" on a product review: a customer who is logged in and bought it, never a guest who typed an
 * address.
 */
class ProductReviewVerifiedTest extends SapphireTest
{
    protected $usesDatabase = true;

    private Product $product;

    private Member $customer;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(Product::class)) {
            $this->markTestSkipped('silvershop/core is not installed');
        }
        $this->logOut();

        $this->product = Product::create(['Title' => 'Mug', 'BasePrice' => 10]);
        $this->product->write();
        $this->product->publishRecursive();
        $this->customer = Member::create(['FirstName' => 'Ada', 'Email' => 'ada@example.com']);
        $this->customer->write();

        // One order with the account, one as a guest
        $this->order(['MemberID' => $this->customer->ID]);
        $this->order(['Email' => 'guest@example.com']);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function guests(): array
    {
        return [
            'an unknown address' => ['someone@example.com'],
            'the address of a guest who bought it' => ['guest@example.com'],
            'the address of an account that bought it' => ['ada@example.com'],
        ];
    }

    #[DataProvider('guests')]
    public function testGuestCanReviewAndIsNotVerified(string $email): void
    {
        $review = $this->review(['AuthorName' => 'Guest', 'AuthorEmail' => $email]);

        $this->assertNotNull($review);
        $this->assertSame($email, $review->AuthorEmail);
        $this->assertFalse((bool) $review->Verified);
    }

    #[DataProvider('guests')]
    public function testGuestWithTheGeneralReviewFormIsNotVerified(string $email): void
    {
        $form = ReviewForm::create($this->controller(), 'ReviewForm', $this->product);
        $form->doSubmitReview(['Rating' => 4, 'AuthorName' => 'Guest', 'AuthorEmail' => $email], $form);

        $review = Review::get()->filter('SubjectID', $this->product->ID)->first();
        $this->assertNotNull($review);
        $this->assertFalse((bool) $review->Verified);
    }

    public function testCustomerWhoBoughtItIsVerified(): void
    {
        $this->logInAs($this->customer);
        $this->assertTrue((bool) $this->review([])->Verified);
    }

    public function testCustomerWhoDidNotBuyItIsNotVerified(): void
    {
        $other = Member::create(['FirstName' => 'Bob', 'Email' => 'bob@example.com']);
        $other->write();
        $this->logInAs($other);
        $this->assertFalse((bool) $this->review([])->Verified);
    }

    public function testPurchaseByAKnownAddress(): void
    {
        $this->assertTrue($this->product->reviewerHasPurchased(null, 'guest@example.com'));
        $this->assertTrue($this->product->reviewerHasPurchased(null, 'ada@example.com'));
        $this->assertFalse($this->product->reviewerHasPurchased(null, 'someone@example.com'));
        $this->assertFalse($this->product->reviewerHasPurchased(null));
    }

    /**
     * @param array<string, string> $data
     */
    private function review(array $data): ?Review
    {
        $controller = $this->controller();
        $form = $controller->ReviewForm();
        $controller->doPostReview(['Rating' => 5, 'Content' => 'Nice'] + $data, $form);

        return Review::get()->filter('SubjectID', $this->product->ID)->first();
    }

    private function controller(): ProductController
    {
        $request = new HTTPRequest('POST', '/');
        $request->setSession(new Session([]));
        $controller = ProductController::create($this->product);
        $controller->setRequest($request);
        $controller->pushCurrent();

        return $controller;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function order(array $data): void
    {
        $order = Order::create($data + ['Status' => 'Paid']);
        $order->write();
        $item = $this->product->createItem(1);
        $item->OrderID = $order->ID;
        $item->write();
    }
}
