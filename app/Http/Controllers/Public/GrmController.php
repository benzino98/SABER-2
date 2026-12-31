<?php

namespace App\Http\Controllers\Public;

use App\Actions\Grievances\SubmitGrievanceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitGrievanceRequest;
use App\Models\Grievance;
use App\Models\GrievanceCategory;
use App\Models\Mda;
use App\Models\Service;
use App\Services\Grm\SmsGatewayInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class GrmController extends Controller
{
    public function landing(): View
    {
        return view('public.grm.landing');
    }

    public function create(Request $request): View
    {
        return view('public.grm.create', [
            'categories' => GrievanceCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'services' => Service::published()->orderBy('title')->get(),
            'preselectedService' => $request->input('service'),
            'preselectedMda' => $request->input('mda'),
        ]);
    }

    public function store(SubmitGrievanceRequest $request, SubmitGrievanceAction $action): RedirectResponse
    {
        $grievance = $action->execute(
            $request->validated(),
            $request->file('attachments', [])
        );

        return redirect()
            ->route('grm.confirmation', ['reference' => $grievance->reference_number])
            ->with('grm_submitted', true);
    }

    public function confirmation(string $reference): View
    {
        $grievance = Grievance::query()
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('public.grm.confirmation', compact('grievance'));
    }

    public function track(Request $request): View
    {
        $reference = strtoupper(trim((string) $request->input('reference', '')));
        $grievance = null;
        $notFound = false;
        $isVerified = false;

        if ($reference !== '') {
            $grievance = Grievance::query()
                ->where('reference_number', $reference)
                ->with([
                    'leadMda',
                    'events' => fn ($q) => $q->where('is_public', true),
                ])
                ->first();

            if (! $grievance) {
                $notFound = true;
            } else {
                $verifiedRefs = $request->session()->get('grm_verified_refs', []);
                $isVerified = in_array($grievance->reference_number, $verifiedRefs, true);

                if ($isVerified) {
                    $grievance->load([
                        'messages' => fn ($q) => $q->whereIn('message_type', ['public_response', 'clarification_request', 'complainant_reply']),
                    ]);
                }
            }
        }

        return view('public.grm.track', compact('reference', 'grievance', 'notFound', 'isVerified'));
    }

    public function requestVerificationCode(Request $request, string $reference, SmsGatewayInterface $sms): RedirectResponse
    {
        $grievance = Grievance::query()->where('reference_number', $reference)->firstOrFail();

        $code = (string) random_int(100000, 999999);
        $grievance->update([
            'tracking_otp_hash' => Hash::make($code),
            'tracking_otp_expires_at' => now()->addMinutes(config('portal.grm.tracking_otp_ttl_minutes', 15)),
        ]);

        if ($grievance->complainant_email) {
            Mail::raw(
                "Your verification code for GRM case {$grievance->reference_number} is: {$code}. It expires in 15 minutes.",
                fn ($m) => $m->to($grievance->complainant_email)->subject("Verification Code: {$grievance->reference_number}")
            );
        } elseif ($grievance->complainant_phone) {
            $sms->send($grievance->complainant_phone, "GRM {$grievance->reference_number} verification code: {$code}");
        }

        return back()->with('status', 'A 6-digit verification code has been sent to the contact channel recorded on this case.');
    }

    public function verifyCode(Request $request, string $reference): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'size:6']]);

        $grievance = Grievance::query()->where('reference_number', $reference)->firstOrFail();

        if (! $grievance->tracking_otp_hash || ! $grievance->tracking_otp_expires_at || now()->greaterThan($grievance->tracking_otp_expires_at)) {
            return back()->withErrors(['code' => 'Verification code has expired. Please request a new code.']);
        }

        if (! Hash::check($request->input('code'), $grievance->tracking_otp_hash)) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        $verifiedRefs = $request->session()->get('grm_verified_refs', []);
        $verifiedRefs[] = $grievance->reference_number;
        $request->session()->put('grm_verified_refs', array_unique($verifiedRefs));

        $grievance->update(['tracking_otp_hash' => null, 'tracking_otp_expires_at' => null]);

        return redirect()->route('grm.track', ['reference' => $grievance->reference_number])
            ->with('status', 'Identity verified. Case responses are now visible below.');
    }
}
