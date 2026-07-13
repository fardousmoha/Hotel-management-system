<?php

declare(strict_types=1);

namespace Controllers;

use Models\Dashboard as DashboardModel;
use Middleware\Auth;

class DashboardController extends Controller
{
    private DashboardModel $dashboard;

    public function __construct()
    {
        $this->dashboard = new DashboardModel();
    }

    public function index(): void
    {
        Auth::check();

        $stats = $this->dashboard->getTodayStats();
        $revenue = $this->dashboard->getRevenue();
        $monthlyRevenue = $this->dashboard->getMonthlyRevenue();
        $recentBookings = $this->dashboard->getRecentBookings();
        $recentActivities = $this->dashboard->getRecentActivities();
        $roomStatus = $this->dashboard->getRoomStatusCounts();

        $this->view('dashboard/index', [
            'pageTitle'        => 'Dashboard',
            'stats'            => $stats,
            'revenue'          => $revenue,
            'monthlyRevenue'   => $monthlyRevenue,
            'recentBookings'   => $recentBookings,
            'recentActivities' => $recentActivities,
            'roomStatus'       => $roomStatus,
        ]);
    }
}
