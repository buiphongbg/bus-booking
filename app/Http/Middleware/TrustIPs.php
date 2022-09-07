<?php

namespace App\Http\Middleware;

use App\Services\SettingService;
use Closure;
use Illuminate\Http\Request;

class TrustIPs
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $requestIP = $request->ip();
        $limitIPs = $this->settingService->getSetting('limit_ips');
        if (!empty($limitIPs)) {
            if (!in_array($requestIP, $limitIPs)) {
                return redirect(route('welcome'));
            }
        }
        $limitDomains = $this->settingService->getSetting('limit_domains');
        if (!empty($limitDomains)) {
            $domainIPs = array_map(function ($domain) {
                return gethostbyname($domain);
            }, $limitDomains);
            if (!in_array($requestIP, $domainIPs)) {
                return redirect(route('welcome'));
            }
        }
        return $next($request);
    }
}
