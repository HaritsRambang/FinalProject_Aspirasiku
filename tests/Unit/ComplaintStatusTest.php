<?php

namespace Tests\Unit;

use App\Enums\ComplaintStatus as S;
use PHPUnit\Framework\TestCase;

class ComplaintStatusTest extends TestCase
{
    public function test_submitted_only_allows_verification_rejection_or_cancellation(): void
    {
        $this->assertSame([S::Verified, S::Rejected, S::Cancelled], S::Submitted->next());
        $this->assertNotContains(S::Resolved, S::Submitted->next());
    }

    public function test_verified_and_processing_follow_lifecycle(): void
    {
        $this->assertSame([S::Processing], S::Verified->next());
        $this->assertSame([S::Resolved], S::Processing->next());
    }

    public function test_terminal_states_cannot_transition(): void
    {
        foreach ([S::Resolved, S::Rejected, S::Cancelled] as $state) {
            $this->assertSame([], $state->next());
        }
    }

    public function test_every_state_has_readable_label(): void
    {
        foreach (S::cases() as $state) {
            $this->assertNotEmpty($state->label());
        }
    }
}
