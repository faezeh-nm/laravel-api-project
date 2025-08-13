<?php

use App\Http\Controllers\ApiController;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

$apiController = new ApiController();


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions)use ($apiController)  {

        $exceptions->render(function(Throwable $ex)use ($apiController){
             DB::rollBack();
             return $apiController->errorResponse($ex->getMessage(), 500);
        });

        // $exceptions->render(function(NotFoundHttpException $ex) use ($apiController){
        //     DB::rollBack();
        //     return $apiController->errorResponse("محتوایی برای درخواست شما یافت نشد", 404);
        // });

        // $exceptions->render(function(ModelNotFoundException $ex) use ($apiController){
        //     DB::rollBack();
        //     return $apiController->errorResponse("مدل مورد نظر برای درخواست شما یافت نشد", 500);
        // });

        // $exceptions->render(function(MethodNotAllowedException $ex) use ($apiController){
        //     DB::rollBack();
        //     return $apiController->errorResponse("نوع درخواست ارسال شده درست نمی باشد", 500);
        // });

    })->create();
