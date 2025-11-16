<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use ReflectionClass;
use ReflectionMethod;

class AspectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $controller = $request->route()->getController();
        $method = $request->route()->getActionMethod();

        $reflectionClass = new ReflectionClass($controller);
        $classAttributes = $reflectionClass->getAttributes();

        $reflectionMethod = new ReflectionMethod($controller, $method);
        $methodAttributes = $reflectionMethod->getAttributes();

        $allAttributes = array_merge($classAttributes, $methodAttributes);

        // تنفيذ التابع الأصلي أولاً
        $result = $controller->{$method}($request);

        foreach ($allAttributes as $attribute) {
            $instance = $attribute->newInstance();

            if(method_exists($instance,'before')){
                $aspectResponse = $instance->before($request);
                if($aspectResponse !== null){ // لو رجع Response، نوقف التابع
                    return $aspectResponse;
                }
            }
        }

        $response = $next($request); // تنفيذ التابع
        
        foreach ($allAttributes as $attribute) {
            $instance = $attribute->newInstance();

            if(method_exists($instance,'after')){
                $aspectResponse = $instance->after($request,$response);
                if($aspectResponse !== null){ // لو رجع Response، نوقف التابع
                    return $aspectResponse;
                }
            }
        }
        return $response;
    }
}

