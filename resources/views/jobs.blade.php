<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Job Listings</title>
        <meta name="description" content="Supabase job listings page">
        <style>
            body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f7f7f7; color: #111827; }
            .page-wrapper { min-height: 100vh; padding: 32px 16px; display: flex; justify-content: center; align-items: flex-start; }
            .card { width: min(100%, 1000px); background: #ffffff; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); border-radius: 24px; padding: 32px; }
            .hero { display: grid; gap: 16px; margin-bottom: 24px; }
            .hero h1 { margin: 0; font-size: clamp(2rem, 3vw, 2.75rem); letter-spacing: -0.04em; }
            .hero p { margin: 0; color: #4b5563; line-height: 1.7; }
            .button { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; background: #1f2937; color: #fff; padding: 12px 18px; border-radius: 999px; font-weight: 600; }
            .button:hover { background: #111827; }
            .jobs-list { display: grid; gap: 18px; }
            .job-card { border: 1px solid #e5e7eb; border-radius: 18px; padding: 22px; background: #ffffff; }
            .job-card h2 { margin: 0 0 8px; font-size: 1.2rem; }
            .job-details { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; color: #6b7280; font-size: 0.95rem; }
            .job-details span { background: #f3f4f6; padding: 6px 10px; border-radius: 999px; }
            .job-body { margin: 0; color: #374151; line-height: 1.7; }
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
                        <h1>Job Listings</h1>
                        <p>Fetching your jobs from Supabase and displaying them in the browser using the Fetch API.</p>
                    </div>
                    <div>
                        <a href="/" class="button">Back to home</a>
                    </div>
                </div>

                <div id="jobs-result" class="status loading">Loading jobs from Supabase...</div>
            </section>
        </main>

        <script>
            const supabaseUrl = @json($supabaseUrl);
            const supabaseKey = @json($supabaseKey);
            const jobsResult = document.getElementById('jobs-result');

            function renderError(message) {
                jobsResult.className = 'status error';
                jobsResult.textContent = 'Error loading jobs: ' + message;
            }

            function renderEmpty() {
                jobsResult.className = 'status';
                jobsResult.textContent = 'No job listings were returned from Supabase.';
            }

            function renderJobs(jobs) {
                if (!Array.isArray(jobs) || jobs.length === 0) {
                    renderEmpty();
                    return;
                }

                const html = jobs.map(job => {
                    const id = job.id ?? 'N/A';
                    const position = job.position || job.title || 'Untitled role';
                    const description = job.description || job.details || 'No description provided.';
                    const salary = job.salary != null ? `$${job.salary.toLocaleString()}` : 'Not specified';
                    const endsAt = job.ends_at || job.end_date || 'No end date';
                    const createdAt = job.created_at || job.createdAt || 'Unknown date';

                    return `
                        <article class="job-card">
                            <div class="job-details" style="justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                                <span><strong>ID:</strong> ${escapeHtml(id)}</span>
                                <span><strong>Salary:</strong> ${escapeHtml(salary)}</span>
                                <span><strong>Ends:</strong> ${escapeHtml(endsAt)}</span>
                            </div>
                            <h2>${escapeHtml(position)}</h2>
                            <div class="job-details">
                                <span>${escapeHtml(createdAt)}</span>
                            </div>
                            <p class="job-body">${escapeHtml(description)}</p>
                            <div class="job-details" style="margin-top: 16px; gap: 12px;">
                                <a href="/jobs/${encodeURIComponent(id)}" class="button" style="background: #f3f4f6; color: #111827; text-decoration: none;">View details</a>
                            </div>
                        </article>
                    `;
                }).join('');

                jobsResult.className = 'jobs-list';
                jobsResult.innerHTML = html;
            }

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            async function loadJobs() {
                if (!supabaseUrl || !supabaseKey || supabaseUrl.includes('YOUR_PROJECT_ID') || supabaseKey.includes('YOUR_ANON_PUBLIC_KEY')) {
                    renderError('Please configure SUPABASE_URL and SUPABASE_KEY in your .env file and restart the app.');
                    return;
                }

                const endpoint = `${supabaseUrl.replace(/\/$/, '')}/rest/v1/jobs`;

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
                    renderJobs(data);
                } catch (error) {
                    renderError(error.message || 'Unknown error.');
                }
            }

            loadJobs();
        </script>
    </body>
</html>
