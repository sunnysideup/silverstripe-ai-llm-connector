<?php


namespace Sunnysideup\AiLlmConnector\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Control\Director;
use SilverStripe\Core\Convert;
use SilverStripe\Dev\BuildTask;
use SilverStripe\Security\SecurityToken;
use Sunnysideup\AiLlmConnector\Api\ConnectorBaseClass;

class TestLLM extends BuildTask
{
    protected string $title = 'Test LLM';

    protected static string $description = 'Connect to LLM and see if something comes back.';

    protected $enabled = true;

    protected static string $commandName = 'acm-test-llm';

    protected $processor;

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $isCli = Director::is_cli();
        $obj = ConnectorBaseClass::inst();
        $question = 'Give me a random amazing fact about nature.';
        $requestedQuestion = $request->requestVar('question');
        if ($requestedQuestion && is_string($requestedQuestion)) {
            // keep a bound on what is sent to the LLM
            $question = mb_substr($requestedQuestion, 0, 2000);
        }
        $escape = fn (string $value): string => $isCli ? $value : Convert::raw2xml($value);
        // calling the LLM costs money: only on POST with a valid security token (or from the command line)
        $mayAsk = $isCli || ($request->isPOST() && SecurityToken::inst()->checkRequest($request));
        if (! $mayAsk) {
            echo '<form method="post" action="">'
                . '<input type="hidden" name="' . Convert::raw2att(SecurityToken::inst()->getName()) . '" value="' . Convert::raw2att(SecurityToken::inst()->getValue()) . '" />'
                . '<label>Question: <input type="text" name="question" size="80" value="' . Convert::raw2att($question) . '" /></label> '
                . '<input type="submit" value="Ask" />'
                . '</form>';

            return;
        }
        $output->writeln('<hr>');
        echo 'Question: <br /><em>' . $escape($question) . '</em>';
        $output->writeln('<hr>');
        $output->writeln('<hr>');
        $output->writeln('<hr>');
        echo 'Answer: <br /><em>' . $escape((string) $obj->askQuestion($question)) . '</em>';
        return Command::SUCCESS;
    }
}
