<?php

namespace App\Http\Controllers;

use App\Http\Requests\QueryCarsRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use App\Models\User;
use DateInterval;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class CarsController extends Controller
{
    public function index(QueryCarsRequest $request): AnonymousResourceCollection|NotFoundHttpException
    {
        $user = User::find($request->user_id);

        if (null === $user) {
            throw new NotFoundHttpException('Cannot find user.',);
        }

        try {
            $startTime = (new DateTime($request->start_time));
        } catch (Throwable) {
            throw new BadRequestException('Cannot get date time from request.');
        }

        $availableTier = $user
            ->getAllPermissions()
            ->filter(fn(Permission $perm) => str_contains($perm?->name ?? '', 'tier.'))
            ->transform(function (Permission $perm) {
                preg_match('/tier\.(.*)\.access/', $perm->name, $match);
                return (int)$match[1];
            })
            ->toArray();

        $modelName = $request->model_name;
        $tier = $request->tier;

        $result = Car::whereIn('car_model_id', function (Builder $query) use ($availableTier) {
            $query
                ->select('id')
                ->from('car_models')
                ->where('tier', '<=', $availableTier);
        })
            ->with('carModel')
            ->whereNotIn('id', function (Builder $query) use ($availableTier, $startTime) {
                $endTime = clone $startTime;
                $endTime = $endTime->add(new DateInterval('PT2H'));

                $query
                    ->select('car_id')
                    ->from('scheduled_trips')
                    ->where('start_time', '<', $endTime->format('Y-m-d H:i:s'))
                    ->where('end_time', '>', $startTime->format('Y-m-d H:i:s'));
            })
            ->when($modelName, function (EloquentBuilder $query, string $modelName) {
                $query->whereHas('carModel', function (EloquentBuilder $query) use ($modelName) {
                    $query->where('model_name', $modelName);
                });
            })
            ->when($tier, function (EloquentBuilder $query, string $tier) {
                $query->whereHas('carModel', function (EloquentBuilder $query) use ($tier) {
                    $query->where('tier', $tier);
                });
            })
            ->get();

        return CarResource::collection($result);
    }
}
