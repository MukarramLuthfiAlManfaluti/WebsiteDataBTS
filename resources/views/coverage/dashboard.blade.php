<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPUnit Coverage Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #333;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .controls {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-success {
            background: #4ade80;
        }

        .btn-danger {
            background: #ef4444;
        }

        .status-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #667eea;
        }

        .status-box.success {
            border-left-color: #4ade80;
        }

        .status-box.error {
            border-left-color: #ef4444;
        }

        .status-box.loading {
            border-left-color: #f59e0b;
        }

        .status-text {
            font-size: 14px;
            color: #666;
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid #667eea;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .iframe-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        iframe {
            width: 100%;
            height: 800px;
            border: none;
            border-radius: 8px;
        }

        .error-message {
            color: #ef4444;
            font-size: 13px;
            margin-top: 10px;
        }

        .success-message {
            color: #4ade80;
            font-size: 13px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 PHPUnit Coverage Dashboard</h1>
            <p>Generate and view code coverage reports with Xdebug</p>
        </div>

        <div class="controls">
            <h3 style="margin-bottom: 20px;">Generate Coverage Report</h3>
            
            <button class="btn" id="generateBtn" onclick="generateCoverage()">
                <span>🚀 Generate Coverage</span>
            </button>

            <div id="statusBox" class="status-box" style="display: none;">
                <div class="status-text">
                    <span id="statusIcon">●</span>
                    <span id="statusMessage">Loading...</span>
                </div>
                <div id="errorMessage" class="error-message"></div>
            </div>
        </div>

        <div class="iframe-container">
            <iframe id="coverageFrame" src="{{ asset('coverage-report-xdebug/dashboard.html') }}"></iframe>
        </div>
    </div>

    <script>
        let isGenerating = false;

        function generateCoverage() {
            if (isGenerating) return;

            isGenerating = true;
            const btn = document.getElementById('generateBtn');
            btn.disabled = true;

            const statusBox = document.getElementById('statusBox');
            statusBox.style.display = 'block';
            statusBox.className = 'status-box loading';
            document.getElementById('statusMessage').innerHTML = '<span class="spinner"></span> Generating coverage report...';

            fetch('{{ route("coverage.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusBox.className = 'status-box success';
                    document.getElementById('statusMessage').textContent = '✓ Coverage report generated successfully!';
                    document.getElementById('errorMessage').textContent = '';
                    
                    // Reload iframe
                    setTimeout(() => {
                        const frameUrl = '{{ asset("coverage-report-xdebug/dashboard.html") }}?t=' + Date.now();
                        document.getElementById('coverageFrame').src = frameUrl;
                    }, 1000);
                } else {
                    statusBox.className = 'status-box error';
                    document.getElementById('statusMessage').textContent = '✗ ' + data.message;
                    document.getElementById('errorMessage').textContent = data.message;
                }
            })
            .catch(error => {
                statusBox.className = 'status-box error';
                document.getElementById('statusMessage').textContent = '✗ Error generating report';
                document.getElementById('errorMessage').textContent = error.message;
            })
            .finally(() => {
                isGenerating = false;
                btn.disabled = false;
            });
        }

        // Load stats on page load
        window.addEventListener('load', () => {
            fetch('{{ route("coverage.stats") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        console.log('Coverage Stats:', data);
                    }
                });
        });
    </script>
</body>
</html>
