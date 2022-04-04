<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Auth;
use App\Models\User;
use App\Models\AuditTrailRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Http\Requests\AuditTrailMarkReadRequest;
use App\Http\Requests\AuditTrailRequestPageRequest;
use App\Http\Requests\AuditTrailRequestStorePersonRequest;
use App\Http\Requests\AuditTrailRequestStoreRegistrantRequest;
use App\Http\Requests\AuditTrailRequestStoreOrganisationRequest;

/**
 * Class AuditTrailRequestController.
 *
 * Only for location administrators
 *
 * @package App\Http\Controllers
 */
class AuditTrailRequestController extends BaseController
{
    /**
     * @return Factory|View
     */
    public function createPersonRequest()
    {
        return view('audit-trail-requests.create-person-request', [
            "user" => Auth::user()
        ]);
    }

    /**
     * @return Factory|View
     */
    public function createRegistrantRequest()
    {
        return view('audit-trail-requests.create-registrant-request', [
            "user" => Auth::user()
        ]);
    }

    /**
     * @return Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function view(string $uuid)
    {
        // Find parent audit trail request
        $auditTrailRequest = AuditTrailRequest::where("id", $uuid)->first();
        if (!$auditTrailRequest) {
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request not found'));
        }

        // Find all the other pages
        $extraPages = [];
        if ($auditTrailRequest->parent) {
            // This is a page from another audit trail request
            foreach ($auditTrailRequest->parent->children as $page) {
                if (!$page->response) {
                    $extraPages[] = $page;
                }
            }
        } else {
            foreach ($auditTrailRequest->children as $page) {
                if (!$page->response) {
                    $extraPages[] = $page;
                }
            }
        }

        return view('audit-trail-requests.view', [
            "request" => $auditTrailRequest,
            "extraPages" => collect($extraPages)
        ]);
    }

    /**
     * @return View|Factory
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $auditTrailRequests = AuditTrailRequest::where(
            "requester",
            $user->email
        )
            ->where("resolved", false)
            ->where("parent_id", null)
            ->where("request_type", "!=", "aggregate")->get();

        return view('audit-trail-requests.index', [
            "requests" => $auditTrailRequests
        ]);
    }

    /**
     * @param AuditTrailRequestStorePersonRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storePersonRequest(AuditTrailRequestStorePersonRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $aggregateRequest = AuditTrailRequest::create([
            'requester' => $user->email,
            'public_key' => base64_encode(config('crypto.audits_public_key')),
            'parent' => $request->parent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'request_type' => 'aggregate',
            'is_aggregate' => true,
            'registration' => json_encode(array_merge(
                [
                    'bsn' => $request->bsn,
                    'surname' => $request->surname,
                    'date_of_birth' => $request->date_of_birth,
                    "organisation" => $user->organisation ? $user->organisation->id : null,
                    'role' => $request->role
                ]
            ), JSON_THROW_ON_ERROR),
        ]);

        $newRequest = $aggregateRequest->replicate();
        $newRequest->request_type = "person";
        $newRequest->aggregate_id = $aggregateRequest->id;
        $newRequest->is_aggregate = false;
        $newRequest->response = null;
        $newRequest->save();

        return redirect()->route('audit-trail-request.index')
            ->with('success', __('Audit trail request filed.'));
    }

    /**
     * @param AuditTrailRequestStoreRegistrantRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeRegistrantRequest(AuditTrailRequestStoreRegistrantRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $aggregateRequest = AuditTrailRequest::create([
            'requester' => $user->email,
            'public_key' => base64_encode(config('crypto.audits_public_key')),
            'parent' => $request->parent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'request_type' => 'aggregate',
            "is_aggregate" => true,
            'registration' => json_encode(array_merge(
                [
                    'registrant' => $request->registrant,
                    "organisation" => $user->organisation ? $user->organisation->id : null,
                    'role' => $request->role
                ]
            ), JSON_THROW_ON_ERROR),
        ]);

        $newRequest = $aggregateRequest->replicate();
        $newRequest->request_type = "registrant";
        $newRequest->aggregate_id = $aggregateRequest->id;
        $newRequest->is_aggregate = false;
        $newRequest->response = null;
        $newRequest->save();

        return redirect()->route('audit-trail-request.index')
            ->with('success', __('Audit trail request filed.'));
    }

    /**
     * @param AuditTrailRequestStoreOrganisationRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeOrganisationRequest(AuditTrailRequestStoreOrganisationRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        AuditTrailRequest::create([
            'requester' => $user->email,
            'public_key' => base64_encode(config('crypto.audits_public_key')),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'request_type' => 'organisation',
            'registration' => json_encode(array_merge(
                [
                    "organisation" => $user->organisation ? $user->organisation->id : null,
                    'role' => "07"
                ]
            ), JSON_THROW_ON_ERROR),
        ]);

        return redirect()->route('audit-trail-request.index')
            ->with('success', __('Audit trail request filed.'));
    }


    /**
     * @param AuditTrailMarkReadRequest  $request
     * @param string  $uuid
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markRead(AuditTrailMarkReadRequest $request, string $uuid): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $auditTrailRequest = AuditTrailRequest::where('id', $uuid)->first();
        if (!$auditTrailRequest) {
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request not found'));
        }
        if ($auditTrailRequest->requester != $user->email) {
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request not allowed by current user'));
        }

        $auditTrailRequest->resolved = true;
        $auditTrailRequest->save();

        return redirect()->route('audit-trail-request.index')
            ->with('success', __('Audit trail request marked as read.'));
    }

    /**
     * Requests a new page for audit trail inspection request instance
     *
     * @param AuditTrailRequestPageRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function requestPage(AuditTrailRequestPageRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Get the parent audit trail request
        $parent = AuditTrailRequest::where("requester", $user->email)->where("id", $request->uuid)->first();
        if (!$parent) {
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request not found'));
        }

        // Check if parent is actually a parent
        if ($parent->parent) {
            // This parent is not a parent, but a child with a parent
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request is not a parent'));
        }

        $offset = $parent->getDecryptedOffset();
        if ($parent->children->count() > 0) {
            // Find the latest page
            $latestPage = $parent->children->sortBy("created_at")->first();
            if ($latestPage) {
                $offset = $latestPage->getDecryptedOffset();
            }
        }

        // Check if the offset has been requested already for this parent
        $offsetExists = AuditTrailRequest::where("parent_id", $parent->id)->where("request_offset", $offset)->first();
        if ($offsetExists) {
            return redirect()->route('audit-trail-request.index')
                ->with('error', __('Audit trail request offset already requested'));
        }

        // Create new audit trail request with parent and offset
        $newPageRequest = $parent->replicate();
        $newPageRequest->request_offset = $offset;
        $newPageRequest->parent_id = $parent->id;
        $newPageRequest->response = null;
        $newPageRequest->save();

        return redirect()->route('audit-trail-request.view', $parent->id);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function fetch(Request $request, string $uuid): JsonResponse
    {
        /** @var string $pubKey */
        $pubKey = $request->header('X-PUBKEY');

        /** @var User $user */
        $user = Auth::user();

        $auditTrailRequest = AuditTrailRequest::where('id', $uuid)->first();

        // Security: only the requester should be allowed to view the inspection requests using this endpoint
        if (!$auditTrailRequest || $user->email != $auditTrailRequest->requester || !$pubKey) {
            return response()->json(['success' => false]);
        }

        if (!$auditTrailRequest->response) {
            // Audit trail request not processed yet
            return response()->json(['response' => $auditTrailRequest, 'success' => false]);
        }

        $aggregate = null;
        $eventCodes = [];
        // Get the aggregate information if available
        if ($auditTrailRequest->aggregate) {
            $aggregateRequest = $auditTrailRequest->aggregate;
            if ($aggregateRequest->response) {
                $aggregate = $aggregateRequest->getLocalizedEncryptedResponse($pubKey);
                $eventCodes = $aggregateRequest->getEventCodeInfo($pubKey);
            }
        }

        // For organisations we only have one request
        if ($auditTrailRequest->request_type == "organisation") {
            $eventCodes = $auditTrailRequest->getEventCodeInfo($pubKey);
        }

        // Get the information from this request
        $out = $auditTrailRequest->getLocalizedEncryptedResponse($pubKey);

        // Create mapping for all event codes that have been used

        return response()->json([
            'response' => $out,
            'aggregate' => $aggregate,
            'eventCodeLegend' => $eventCodes,
            'success' => true
        ]);
    }
}
