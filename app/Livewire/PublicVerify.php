<?php

namespace App\Livewire;

use App\Models\MedicineUnit;
use App\Services\VerificationService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class PublicVerify extends Component
{
    public string $uuid = '';

    public ?string $resultStatus = null;

    public string $resultMessage = '';

    public ?int $resultUnitId = null;

    public string $resultInterpretation = '';

    public string $recommendedAction = '';

    public string $verifiedAt = '';

    public string $certificateNumber = '';

    /**
     * @var array{label: string, headline: string, meaning: string, action: string, tone: string, icon: string}
     */
    public array $resultSeverity = [];

    /**
     * @var array<int, array{label: string, value: string, tone: string}>
     */
    public array $verificationSignals = [];

    /**
     * @var array<int, array{status: string, label: string, meaning: string, tone: string}>
     */
    public array $statusGuide = [];

    public function mount(?string $uuid = null): void
    {
        $this->statusGuide = $this->statusGuide();

        if ($uuid) {
            $this->uuid = $uuid;
            $this->applyResult(app(VerificationService::class)->verify($uuid, request()));
        }
    }

    public function verify(VerificationService $verificationService): void
    {
        $this->validate(['uuid' => ['required', 'string', 'max:80']]);

        $key = 'public-verify-action:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 20)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'uuid' => "Too many verification attempts. Try again in {$seconds} seconds.",
            ]);
        }

        RateLimiter::hit($key, 60);
        $this->applyResult($verificationService->verify($this->uuid, request()));
    }

    public function render()
    {
        return view('livewire.public.verify', [
            'unit' => $this->resultUnitId
                ? MedicineUnit::with(['drugType', 'batch', 'manufacturer', 'currentOwner', 'transfers.fromOrganization', 'transfers.toOrganization'])
                    ->find($this->resultUnitId)
                : null,
        ]);
    }

    private function applyResult(array $result): void
    {
        $unit = $result['unit'] ?? null;

        $this->resultStatus = $result['status'];
        $this->resultMessage = $result['message'];
        $this->resultUnitId = $unit?->id;
        $this->verifiedAt = now()->toDayDateTimeString();
        $this->certificateNumber = 'LUM-'.now()->format('YmdHis').'-'.str_pad((string) ($unit?->id ?? 0), 5, '0', STR_PAD_LEFT);

        $guidance = $this->guidanceForStatus($this->resultStatus);
        $this->resultInterpretation = $guidance['interpretation'];
        $this->recommendedAction = $guidance['action'];
        $this->resultSeverity = $this->severityForStatus($this->resultStatus);
        $this->verificationSignals = $this->signalsForResult($this->resultStatus, $unit instanceof MedicineUnit);
    }

    /**
     * @return array{interpretation: string, action: string}
     */
    private function guidanceForStatus(string $status): array
    {
        return match ($status) {
            'genuine' => [
                'interpretation' => 'This UUID exists in the traceability register and has no expired, recalled, sold, or suspicious status at the time of verification.',
                'action' => 'Confirm the product name, strength, batch, and packaging details before dispensing or use.',
            ],
            'expired' => [
                'interpretation' => 'This medicine unit is past the recorded batch expiry date or has been marked expired.',
                'action' => 'Do not dispense. Remove from normal stock and escalate through pharmacy or regulator procedure.',
            ],
            'recalled' => [
                'interpretation' => 'This medicine unit or its batch has been recalled in the traceability register.',
                'action' => 'Remove from circulation immediately and follow the official recall instructions for your program.',
            ],
            'sold' => [
                'interpretation' => 'This medicine unit has already been sold or dispensed in the system.',
                'action' => 'Treat duplicate sale attempts as suspicious and verify the package with the seller or regulator.',
            ],
            'suspicious' => [
                'interpretation' => 'This medicine unit has been flagged for investigation by an authorized supply-chain user.',
                'action' => 'Do not dispense until the unit is reviewed and cleared by authorized staff.',
            ],
            default => [
                'interpretation' => 'No matching UUID was found in the traceability register for the code provided.',
                'action' => 'Check the code carefully. If the package still appears questionable, contact the pharmacy, manufacturer, or regulator.',
            ],
        };
    }

    /**
     * @return array{label: string, headline: string, meaning: string, action: string, tone: string, icon: string}
     */
    private function severityForStatus(string $status): array
    {
        return match ($status) {
            'genuine' => [
                'label' => 'Genuine',
                'headline' => 'Verified unit',
                'meaning' => 'The unit exists in the registry and passed the current expiry, recall, and suspicious-status checks.',
                'action' => 'Use normal dispensing or receiving procedures after matching the physical package details.',
                'tone' => 'genuine',
                'icon' => 'check',
            ],
            'expired' => [
                'label' => 'Expired',
                'headline' => 'Do not dispense',
                'meaning' => 'The batch expiry date has passed or the unit has been marked expired.',
                'action' => 'Remove from saleable stock and follow your expired-product procedure.',
                'tone' => 'expired',
                'icon' => 'clock',
            ],
            'recalled' => [
                'label' => 'Recalled',
                'headline' => 'Remove immediately',
                'meaning' => 'The unit or batch has been recalled by authorized supply-chain oversight.',
                'action' => 'Quarantine the package and follow the official recall instructions.',
                'tone' => 'recalled',
                'icon' => 'alert',
            ],
            'suspicious' => [
                'label' => 'Suspicious',
                'headline' => 'Escalate for review',
                'meaning' => 'The unit has been flagged for investigation by an authorized operator.',
                'action' => 'Do not dispense until an authorized team clears the unit.',
                'tone' => 'suspicious',
                'icon' => 'flag',
            ],
            'sold' => [
                'label' => 'Already dispensed',
                'headline' => 'Duplicate check required',
                'meaning' => 'The unit has already been recorded as sold or dispensed.',
                'action' => 'Treat repeat presentation as a possible exception and escalate if the package is still in circulation.',
                'tone' => 'expired',
                'icon' => 'clock',
            ],
            default => [
                'label' => 'Not found',
                'headline' => 'Registry mismatch',
                'meaning' => 'No matching medicine unit was found for the code provided.',
                'action' => 'Check the code again and escalate if the package remains questionable.',
                'tone' => 'suspicious',
                'icon' => 'alert',
            ],
        };
    }

    /**
     * @return array<int, array{status: string, label: string, meaning: string, tone: string}>
     */
    private function statusGuide(): array
    {
        return [
            [
                'status' => 'genuine',
                'label' => 'Genuine',
                'meaning' => 'Registered unit, current expiry, no recall, no suspicious flag.',
                'tone' => 'genuine',
            ],
            [
                'status' => 'expired',
                'label' => 'Expired',
                'meaning' => 'Product should not be dispensed because the expiry control failed.',
                'tone' => 'expired',
            ],
            [
                'status' => 'recalled',
                'label' => 'Recalled',
                'meaning' => 'Product should be quarantined and handled under recall procedure.',
                'tone' => 'recalled',
            ],
            [
                'status' => 'suspicious',
                'label' => 'Suspicious',
                'meaning' => 'Product has been flagged and should be escalated before use.',
                'tone' => 'suspicious',
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, value: string, tone: string}>
     */
    private function signalsForResult(string $status, bool $unitFound): array
    {
        if (! $unitFound) {
            return [
                ['label' => 'Registry lookup', 'value' => 'No match', 'tone' => 'risk'],
                ['label' => 'Batch expiry', 'value' => 'Unavailable', 'tone' => 'caution'],
                ['label' => 'Movement trail', 'value' => 'Unavailable', 'tone' => 'caution'],
            ];
        }

        return [
            ['label' => 'Registry lookup', 'value' => 'Matched', 'tone' => $status === 'genuine' ? 'genuine' : 'caution'],
            ['label' => 'Batch expiry', 'value' => $status === 'expired' ? 'Failed' : 'Checked', 'tone' => $status === 'expired' ? 'risk' : 'genuine'],
            ['label' => 'Movement trail', 'value' => 'Available', 'tone' => in_array($status, ['recalled', 'suspicious'], true) ? 'risk' : 'genuine'],
        ];
    }
}
