<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Core\Services\FormSubmissionService;
use App\Models\ContactModel;

final class ContactTest extends TestCase
{
    public function testCheckEmptyContactForm(): void
    {
        $contactModel = (new \ReflectionClass(ContactModel::class))->newInstanceWithoutConstructor();
        $empty = $contactModel->checkContactForm(array());
        $emptyVal = array(
            'Name is required',
            'Email is required',
            'Phone is required',
            'Comment is required',
        );
        $this->assertSame($emptyVal, $empty);
    }

    public function testCheckContactFormReturnsOnlyEmailErrorWhenEmailIsInvalid(): void
    {
        $contactModel = (new \ReflectionClass(ContactModel::class))->newInstanceWithoutConstructor();

        $errors = $contactModel->checkContactForm(array(
            'name' => 'Jane Doe',
            'email' => 'not-an-email',
            'phone' => '555-0100',
            'comment' => 'Need help with growth.',
        ));

        $this->assertSame(array('Email is required'), $errors);
    }

    public function testCheckContactFormReturnsNoErrorsForValidPayload(): void
    {
        $contactModel = (new \ReflectionClass(ContactModel::class))->newInstanceWithoutConstructor();

        $errors = $contactModel->checkContactForm(array(
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-0100',
            'comment' => 'Need help with growth.',
            'interests' => array('SEO', 'Automation'),
        ));

        $this->assertSame(array(), $errors);
    }

    public function testBuildMessageIncludesAutomationCalculatorContext(): void
    {
        $contactModel = (new \ReflectionClass(ContactModel::class))->newInstanceWithoutConstructor();
        $method = (new \ReflectionClass(ContactModel::class))->getMethod('buildMessage');

        $message = $method->invoke($contactModel, array(
            'comment' => 'Please assess this workflow.',
            'calculator_source' => 'Automation ROI Calculator',
            'calculator_workflow' => 'Lead management and follow-ups',
            'calculator_summary' => "Workflow: Lead management and follow-ups\nFirst-year ROI: 125%",
        ), 'contact');

        $this->assertStringContainsString('Please assess this workflow.', $message);
        $this->assertStringContainsString('Calculator Source: Automation ROI Calculator', $message);
        $this->assertStringContainsString('Calculator Workflow: Lead management and follow-ups', $message);
        $this->assertStringContainsString("Calculator Summary:\nWorkflow: Lead management and follow-ups\nFirst-year ROI: 125%", $message);
    }

    public function testDetectsHtmlAndCodePayloadsAsMalicious(): void
    {
        $service = (new \ReflectionClass(FormSubmissionService::class))->newInstanceWithoutConstructor();

        $this->assertTrue($service->containsMaliciousInput(array(
            'name' => '<script>alert("xss")</script>',
            'email' => 'jane@example.com',
            'comment' => 'normal text',
        )));

        $this->assertTrue($service->containsMaliciousInput(array(
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'comment' => '<?php echo "code"; ?>',
        )));

        $this->assertFalse($service->containsMaliciousInput(array(
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'comment' => 'This is a normal message with < and > symbols for pricing.',
        )));
    }
}
