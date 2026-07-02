<?php

namespace App\Filament\Widgets;

use App\Enums\RequestStatus;
use App\Enums\ReviewStatus;
use App\Enums\TutorStatus;
use App\Enums\UserRole;
use App\Models\Review;
use App\Models\TuitionRequest;
use App\Models\TutorProfile;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Render inline (not deferred) so counts appear immediately on load.
    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $pendingTutors = TutorProfile::where('status', TutorStatus::Pending)->count();
        $unreleased = TuitionRequest::where('contact_released', false)
            ->whereIn('status', [RequestStatus::Pending->value, RequestStatus::Accepted->value])
            ->count();
        $pendingReviews = Review::where('status', ReviewStatus::Pending)->count();

        return [
            Stat::make('Tutors awaiting verification', $pendingTutors)
                ->description(TutorProfile::approved()->count().' approved')
                ->color($pendingTutors > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-identification'),

            Stat::make('Leads to release', $unreleased)
                ->description(TuitionRequest::count().' total requests')
                ->color($unreleased > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-inbox-arrow-down'),

            Stat::make('Reviews to moderate', $pendingReviews)
                ->description(Review::where('status', ReviewStatus::Approved)->count().' published')
                ->color($pendingReviews > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-star'),

            Stat::make('Students', User::where('role', UserRole::Student)->count())
                ->description(User::where('role', UserRole::Tutor)->count().' tutors registered')
                ->icon('heroicon-o-users'),
        ];
    }
}
