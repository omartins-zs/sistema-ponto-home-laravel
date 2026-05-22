<?php

namespace App\Http\Controllers;

use App\Actions\Point\CreatePointRecordAction;
use App\Exceptions\InvalidPointTransitionException;
use App\Http\Requests\StorePointRecordRequest;
use Illuminate\Http\RedirectResponse;

class PointRecordController extends Controller
{
    public function __construct(
        private readonly CreatePointRecordAction $createPointRecordAction,
    ) {}

    public function store(StorePointRecordRequest $request): RedirectResponse
    {
        try {
            $this->createPointRecordAction->handle($request->user(), $request->status());
        } catch (InvalidPointTransitionException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Marcação registrada com sucesso.');
    }
}
