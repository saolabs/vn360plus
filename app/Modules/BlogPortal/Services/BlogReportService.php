<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\BlogPortal\Models\BlogReport;
use App\Modules\BlogPortal\Repositories\BlogReportRepository;
use Illuminate\Http\Request;
use Saola\Core\Services\ModuleService;

class BlogReportService extends ModuleService
{
    public function __construct(BlogReportRepository $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function adminBlog(BlogReport $report, Request $request): string
    {
        return $report->blog ? '/'.$report->blog->slug : '';
    }

    public function adminReporter(BlogReport $report, Request $request): string
    {
        return (string) ($report->reporter?->username ?? '');
    }

    public function adminStatus(BlogReport $report, Request $request): string
    {
        return ['open' => 'Chờ xử lý', 'resolved' => 'Đã xử lý', 'dismissed' => 'Bỏ qua'][$report->status] ?? (string) $report->status;
    }

    public function statusOptions(Request $request, ?BlogReport $report = null): array
    {
        return ['open' => 'admin.reports.open', 'resolved' => 'admin.reports.resolved', 'dismissed' => 'admin.reports.dismissed'];
    }
}
