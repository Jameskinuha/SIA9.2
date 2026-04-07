<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Job Detail</title>
        <meta name="description" content="Supabase single job detail page">
        <style>
            body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f7f7f7; color: #111827; }
            .page-wrapper { min-height: 100vh; padding: 32px 16px; display: flex; justify-content: center; align-items: flex-start; }
            .card { width: min(100%, 900px); background: #ffffff; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); border-radius: 24px; padding: 32px; }
            .hero { display: grid; gap: 16px; margin-bottom: 24px; }
            .hero h1 { margin: 0; font-size: clamp(2rem, 3vw, 2.75rem); letter-spacing: -0.04em; }
            .hero p { margin: 0; color: #4b5563; line-height: 1.7; }
            .button { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; background: #1f2937; color: #fff; padding: 12px 18px; border-radius: 999px; font-weight: 600; }
            .button:hover { background: #111827; }
            .job-card { border: 1px solid #e5e7eb; border-radius: 18px; padding: 28px; background: #ffffff; }
            .job-card h2 { margin: 0 0 12px; font-size: 2rem; }
            .job-meta { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 22px; color: #6b7280; font-size: 0.95rem; }
            .job-meta span { background: #f3f4f6; padding: 10px 14px; border-radius: 999px; }
            .job-body { margin: 0; color: #374151; line-height: 1.8; white-space: pre-wrap; }
            .status { padding: 16px; text-align: center; border-radius: 16px; background: #f8fafc; color: #334155; }
            .status.error { background: #fee2e2; color: #991b1b; }
            .status.loading { background: #e0f2fe; color: #0369a1; }
        </style>
    </head>
    <body>
        <main class="page-wrapper">
            <section class="card">
                <div class="hero">
                    <div>
                        <h1>Job Details</h1>
                        <p>Fetching the job record from Supabase and showing the full detail page.</p>
                    </div>
                    <div>
                        <a href="/jobs" class="button">Back to listings</a>
                    </div>
                </div>

                <div id="job-detail" class="status loading">Loading job details...</div>
            </section>
        </main>

        <script>
            const supabaseUrl = @json($supabaseUrl);
            const supabaseKey = @json($supabaseKey);
            const jobId = @json($jobId);
            const detailElement = document.getElementById('job-detail');

            function renderError(message) {
                detailElement.className = 'status error';
                detailElement.textContent = 'Error loading job: ' + message;
            }

            function renderNotFound() {
                detailElement.className = 'status';
                detailElement.textContent = 'No job was found for ID ' + escapeHtml(jobId) + '.';
            }

            function renderJob(job) {
                const salary = job.salary != null ? `$${Number(job.salary).toLocaleString()}` : 'Not specified';
                const endsAt = job.ends_at || job.end_date || 'No end date';
                const createdAt = job.created_at || job.createdAt || 'Unknown date';

                detailElement.className = 'job-card';
                detailElement.innerHTML = `
                    <div class="job-meta">
                        <span><strong>ID:</strong> ${escapeHtml(job.id ?? 'N/A')}</span>
                        <span><strong>Salary:</strong> ${escapeHtml(salary)}</span>
                        <span><strong>Ends:</strong> ${escapeHtml(endsAt)}</span>
                        <span><strong>Created:</strong> ${escapeHtml(createdAt)}</span>
                    </div>
                    <h2>${escapeHtml(job.position || job.title || 'Untitled role')}</h2>
                    <p class="job-body">${escapeHtml(job.description || job.details || 'No description provided.')}</p>
                `;
            }

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            async function loadJob() {
                if (!supabaseUrl || !supabaseKey || supabaseUrl.includes('YOUR_PROJECT_ID') || supabaseKey.includes('YOUR_ANON_PUBLIC_KEY')) {
                    renderError('Please configure SUPABASE_URL and SUPABASE_KEY in your .env file and restart the app.');
                    return;
                }

                if (!jobId) {
                    renderError('Missing job id.');
                    return;
                }

                const endpoint = `${supabaseUrl.replace(/\/$/, '')}/rest/v1/jobs?id=eq.${encodeURIComponent(jobId)}`;

                try {
                    const response = await fetch(endpoint, {
                        headers: {
                            apikey: supabaseKey,
                            Authorization: `Bearer ${supabaseKey}`,
                            Accept: 'application/json'
                        }
                    });

                    if (!response.ok) {
                        const body = await response.text();
                        throw new Error(`${response.status} ${response.statusText} - ${body}`);
                    }

                    const data = await response.json();
                    if (!Array.isArray(data) || data.length === 0) {
                        renderNotFound();
                        return;
                    }

                    renderJob(data[0]);
                } catch (error) {
                    renderError(error.message || 'Unknown error.');
                }
            }

            loadJob();
        </script>
    </body>
</html>
