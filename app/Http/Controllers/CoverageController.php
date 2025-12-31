<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class CoverageController extends Controller
{
    /**
     * Show coverage dashboard
     */
    public function dashboard()
    {
        $coveragePath = public_path('coverage-report-xdebug/dashboard.html');
        
        if (!file_exists($coveragePath)) {
            return view('coverage.no-report');
        }
        
        return view('coverage.dashboard');
    }

    /**
     * Generate coverage report
     */
    public function generate()
    {
        try {
            // Set environment variable for Xdebug coverage mode
            putenv('XDEBUG_MODE=coverage');
            
            // Run tests with coverage
            $exitCode = Artisan::call('test', [
                '--coverage' => true,
                '--coverage-html' => 'public/coverage-report-xdebug',
            ]);

            if ($exitCode === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Coverage report generated successfully!',
                    'dashboard_url' => route('coverage.dashboard'),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Tests failed. Some tests did not pass.',
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating coverage: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show coverage report index
     */
    public function index()
    {
        $indexPath = public_path('coverage-report-xdebug/index.html');
        
        if (!file_exists($indexPath)) {
            return view('coverage.no-report');
        }
        
        return view('coverage.index');
    }

    /**
     * Get coverage statistics
     */
    public function stats()
    {
        $dashboardPath = public_path('coverage-report-xdebug/dashboard.html');
        
        if (!file_exists($dashboardPath)) {
            return response()->json([
                'status' => 'no-report',
                'message' => 'No coverage report available. Generate one first.',
            ]);
        }

        // Parse dashboard to extract stats
        $content = file_get_contents($dashboardPath);
        
        // Extract coverage percentage using regex
        preg_match('/Total:\s*([0-9.]+)\s*%/', $content, $matches);
        $totalCoverage = $matches[1] ?? 'N/A';

        return response()->json([
            'status' => 'success',
            'total_coverage' => $totalCoverage,
            'report_generated_at' => date('Y-m-d H:i:s', filemtime($dashboardPath)),
        ]);
    }
}
