<?php

declare(strict_types=1);

use App\Logging\AddTraceContext;
use Monolog\Level;
use Monolog\LogRecord;
use OpenTelemetry\API\Trace\Span;
use OpenTelemetry\API\Trace\SpanContext;

function logRecord(): LogRecord
{
    return new LogRecord(new DateTimeImmutable, 'production', Level::Error, 'Boom', extra: ['keep' => 'me']);
}

it('adds the current trace and span IDs', function (): void {
    $scope = Span::wrap(SpanContext::create('0af7651916cd43dd8448eb211c80319c', 'b7ad6b7169203331'))->activate();

    try {
        $record = (new AddTraceContext)(logRecord());
    } finally {
        $scope->detach();
    }

    expect($record->extra)->toBe([
        'keep' => 'me',
        'trace_id' => '0af7651916cd43dd8448eb211c80319c',
        'span_id' => 'b7ad6b7169203331',
    ]);
});

it('leaves records outside a trace alone', function (): void {
    expect((new AddTraceContext)(logRecord())->extra)->toBe(['keep' => 'me']);
});

it('is used by the stderr channel', function (): void {
    expect(config('logging.channels.stderr.processors'))->toContain(AddTraceContext::class);
});
