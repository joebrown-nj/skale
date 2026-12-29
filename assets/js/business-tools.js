// INTEGRATION: Set these to your existing same-origin PHP endpoints.
// scan endpoint: POST JSON {url}; returns {id,url,pagesScanned,resourcesChecked,successfulRequests,hasMore,findings:[{status,url,source,action}]}.
// report endpoint: POST JSON {reportId,email,helpRequested}; returns {success:true}.
// For asynchronous jobs, replace the scan request with your start/poll workflow and call updateProgress with real counts.
// const config = {
//     scanEndpoint: '/business-tools/run',
//     reportEndpoint: '/business-tools/run'
// };
// const $ = id => document.getElementById(id);
// let report = null,
//     controller = null;

const skaleToolName = () => {
    const path = window.location.pathname;
    if (path.includes('automation-roi-calculator')) return 'automation_roi_calculator';
    if (path.includes('http-error-checker')) return 'http_error_checker';
    if (path.includes('xml-sitemap-generator')) return 'xml_sitemap_generator';
    return 'business_tools';
};

const skaleTrackGa4 = (eventName, params = {}) => {
    window.skaleTrackGa4Event?.(eventName, params);
};

const skaleSetLeadSource = toolName => {
    try {
        sessionStorage.setItem('skaleToolLeadSource', toolName);
    } catch (error) {
        // Analytics attribution is optional when browser storage is unavailable.
    }
};

document.addEventListener('click', event => {
    const link = event.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href') || '';
    const toolNames = {
        '/business-tools/automation-roi-calculator': 'automation_roi_calculator',
        '/business-tools/http-error-checker': 'http_error_checker',
        '/business-tools/xml-sitemap-generator': 'xml_sitemap_generator',
    };
    const toolName = Object.entries(toolNames).find(([path]) => href.includes(path))?.[1];

    if (toolName) {
        skaleTrackGa4('business_tool_click', {
            tool_name: toolName,
            cta_location: 'tool_navigation',
        });
    }

    if (href.includes('/contact') && skaleToolName() !== 'business_tools') {
        skaleSetLeadSource(skaleToolName());
        skaleTrackGa4('tool_service_cta_click', {
            tool_name: skaleToolName(),
            cta_location: link.id || 'service_cta',
        });
    }
});

// function updateProgress(percent, message) {
//     $('progressFill').style.width = percent + '%';
//     $('progressBar').setAttribute('aria-valuenow', percent);
//     $('progressText').textContent = message;
// }

// function actionFor(status) {
//     if (status === 404) return 'Correct the link or restore the resource.';
//     if (status === 403) return 'Review permissions and crawler restrictions.';
//     if (status === 429) return 'Retry later; review rate limits.';
//     if (status >= 500) return 'Investigate hosting and application logs.';
//     return 'Review the response and verify manually.';
// }

// function renderRows() {
//     const filter = $('filter').value,
//         q = $('searchResults').value.toLowerCase();
//     const rows = report.findings.filter(r => {
//         const s = String(r.status ?? '');
//         return (filter === 'all' || (filter === 'other' ? !/^[45]/.test(s) : s.startsWith(filter))) && [r.url, r.source, r.status].join(' ').toLowerCase().includes(q)
//     });
//     $('resultRows').replaceChildren();
//     for (const r of rows) {
//         const tr = document.createElement('tr');
//         for (const value of [r.status ?? 'Unverified', r.url, r.source ?? '—', r.action || actionFor(Number(r.status))]) {
//             const td = document.createElement('td');
//             td.textContent = value;
//             tr.append(td)
//         }
//         $('resultRows').append(tr)
//     }
//     $('emptyResults').hidden = rows.length > 0;
// }

// function renderReport(data) {
//     if (!Array.isArray(data.findings)) throw Error('Unexpected report format.');
//     report = data;
//     $('reportUrl').textContent = data.url;
//     $('pagesCount').textContent = data.pagesScanned;
//     $('resourceCount').textContent = data.resourcesChecked;
//     $('successCount').textContent = data.successfulRequests;
//     $('issueCount').textContent = data.findings.length;
//     $('coverageNotice').textContent = data.hasMore ? 'The free scan limit was reached. Additional discovered pages remain unchecked.' : 'All pages discovered within this crawl were checked. This does not guarantee every page on your website was discovered.';
//     $('fullReportCard').hidden = !data.hasMore;
//     $('recommendation').textContent = data.findings.some(r => Number(r.status) >= 500) ? 'Investigate server errors first, then review broken links and other failed requests.' : data.findings.length ? 'Review broken internal links and failed resources. Verify blocked requests manually.' : 'No issues were reported by this crawl. Other website problems may still exist.';
//     $('helpHeading').textContent = data.findings.length ? 'Found problems? Let’s get them fixed.' : 'Want a deeper website review?';
//     $('helpCopy').textContent = data.findings.length ? 'You may not need a new website. Targeted repairs can make a meaningful difference.' : 'Explore performance, usability and conversion opportunities beyond HTTP responses.';
//     const link = new URL('https://skaleup.it.com/contact');
//     if (data.id) link.searchParams.set('report_id', data.id);
//     $('helpLink').href = link.href;
//     renderRows();
//     $('results').hidden = false;
//     AOS.refreshHard();
//     $('results').scrollIntoView({
//         behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
//     });
// }
// $('scanForm').addEventListener('submit', async e => {
//     e.preventDefault();
//     $('scanMessage').textContent = '';
//     if (!config.scanEndpoint) {
//         $('scanMessage').textContent = 'Scanner integration required: configure your existing PHP scan endpoint in this template.';
//         return
//     }
//     let url;
//     try {
//         url = new URL($('website').value);
//         if (!['http:', 'https:'].includes(url.protocol)) throw Error()
//     } catch {
//         $('scanMessage').textContent = 'Enter a valid HTTP or HTTPS website address.';
//         return
//     }
//     $('results').hidden = true;
//     $('scanButton').disabled = true;
//     $('progressSection').hidden = false;
//     controller = new AbortController();
//     updateProgress(0, 'Scan requested. Waiting for the server to complete the crawl.');
//     try {
//         const res = await fetch(config.scanEndpoint, {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json'
//             },
//             body: JSON.stringify({
//                 url: url.href
//             }),
//             signal: controller.signal
//         });
//         if (!res.ok) throw Error('The scan could not be completed. Please try again later.');
//         renderReport(await res.json())
//     } catch (err) {
//         $('scanMessage').textContent = err.name === 'AbortError' ? 'Request canceled. The server may still be processing the crawl.' : err.message
//     } finally {
//         $('scanButton').disabled = false;
//         $('progressSection').hidden = true;
//         controller = null
//     }
// });
// $('cancelScan').addEventListener('click', () => controller?.abort());
// $('filter').addEventListener('change', renderRows);
// $('searchResults').addEventListener('input', renderRows);
// $('downloadCsv').addEventListener('click', () => {
//     if (!report) return;
//     const cell = v => '"' + String(v ?? '').replace(/^[\s]*[=+\-@\t\r]/, "'$&").replaceAll('"', '""') + '"';
//     const csv = [
//         ['Status', 'URL', 'Source', 'Recommended action'], ...report.findings.map(r => [r.status, r.url, r.source, r.action || actionFor(Number(r.status))])
//     ].map(row => row.map(cell).join(',')).join('\r\n');
//     const u = URL.createObjectURL(new Blob([csv], {
//         type: 'text/csv;charset=utf-8'
//     }));
//     const a = document.createElement('a');
//     a.href = u;
//     a.download = 'skale-website-error-report.csv';
//     a.click();
//     setTimeout(() => URL.revokeObjectURL(u), 1000)
// });
// $('reportForm').addEventListener('submit', async e => {
//     e.preventDefault();
//     if (!config.reportEndpoint) {
//         $('reportMessage').textContent = 'Report request integration required.';
//         return
//     }
//     const button = e.submitter;
//     button.disabled = true;
//     try {
//         const res = await fetch(config.reportEndpoint, {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json'
//             },
//             body: JSON.stringify({
//                 reportId: report.id,
//                 email: $('reportEmail').value,
//                 helpRequested: $('helpRequested').checked
//             })
//         });
//         if (!res.ok || !(await res.json()).success) throw Error();
//         $('reportMessage').textContent = 'Your report request has been received.';
//         button.hidden = true
//     } catch {
//         $('reportMessage').textContent = 'Unable to submit your request. Please try again.'
//     } finally {
//         button.disabled = false
//     }
// });


const createResponseError = (response, payload) => {
    const message = Array.isArray(payload.error)
        ? payload.error.join(' ')
        : (payload.error || 'Something went wrong.');
    const error = new Error(message);
    error.status = response.status;
    error.retryAfter = Number(payload.retry_after || 0);
    return error;
};

const normalizeWebsiteUrl = value => {
    const trimmed = String(value || '').trim();
    if (!trimmed) throw new Error('Enter a valid HTTP or HTTPS website address.');

    const candidate = /^[a-z][a-z0-9+.-]*:\/\//i.test(trimmed)
        ? trimmed
        : `https://${trimmed.replace(/^\/\//, '')}`;

    try {
        const url = new URL(candidate);
        if (!['http:', 'https:'].includes(url.protocol) || !url.hostname || url.username || url.password) {
            throw new Error();
        }
        return url.href;
    } catch {
        throw new Error('Enter a valid HTTP or HTTPS website address.');
    }
};

const showCrawlRateLimitCountdown = (element, error, button) => {
    if (error.status !== 429 && error.retryAfter <= 0) return false;

    let remaining = Math.max(1, Math.ceil(error.retryAfter || 20));
    if (element._crawlCountdownTimer) clearInterval(element._crawlCountdownTimer);
    if (button) button.disabled = true;

    const render = () => {
        if (remaining <= 0) {
            element.textContent = 'Another crawl can be requested now.';
            if (button) button.disabled = false;
            clearInterval(element._crawlCountdownTimer);
            element._crawlCountdownTimer = null;
            return;
        }
        element.textContent = `Please wait ${remaining} second${remaining === 1 ? '' : 's'} before starting another crawl.`;
    };

    render();
    element._crawlCountdownTimer = setInterval(() => {
        remaining -= 1;
        render();
    }, 1000);
    return true;
};

const uniqueFoundOnUrls = value => {
    const candidates = Array.isArray(value) ? value : [value];
    const urls = [];
    const seen = new Set();

    candidates.flat().forEach(candidate => {
        if (candidate === null || candidate === undefined) return;
        const text = String(candidate).trim();
        if (!text) return;

        const matches = text.match(/https?:\/\/[^\s<>"|]+/gi);
        const parts = matches && matches.length ? matches : text.split(/\r?\n|[,;|]/);
        parts.forEach(part => {
            let url = part.trim().replace(/^[("'[]+|[)"'\],;]+$/g, '');
            if (!/^https?:\/\//i.test(url)) return;
            try {
                const parsed = new URL(url);
                parsed.hash = '';
                const key = parsed.href.replace(/\/$/, '').toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    urls.push(url.replace(/\/$/, ''));
                }
            } catch {
                const key = url.replace(/\/$/, '').toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    urls.push(url.replace(/\/$/, ''));
                }
            }
        });
    });

    return urls;
};

const renderFoundOnCell = (cell, value) => {
    const urls = uniqueFoundOnUrls(value);
    if (!urls.length) {
        cell.textContent = '—';
        return;
    }

    urls.slice(0, 5).forEach(url => {
        const line = document.createElement('div');
        line.className = 'found-on-url';
        line.textContent = url;
        cell.appendChild(line);
    });

    if (urls.length > 5) {
        const cta = document.createElement('a');
        cta.className = 'found-on-cta';
        cta.href = document.querySelector('#tool-unlock-form')
            ? '#tool-unlock-form'
            : (document.querySelector('#fullReportCard') ? '#fullReportCard' : '#reportForm');
        cta.textContent = 'Get the full report';
        cell.appendChild(cta);
    }
};

(() => {
    const workspace = document.querySelector('[data-business-tool]');
    if (!workspace) return;
    const runForm = document.querySelector('#tool-run-form');
    const unlockForm = document.querySelector('#tool-unlock-form');
    const status = document.querySelector('#tool-status');
    const results = document.querySelector('#tool-results');
    const wait = milliseconds => new Promise(resolve => setTimeout(resolve, milliseconds));
    const showStatus = (message, error = false) => { 
        status.hidden=false; 
        status.classList.toggle('is-error',error); 
        status.textContent=message; 
    };
    const readResponse = async response => { 
        let data; 
        try{
            data=await response.json()
        }catch(error){
            throw new Error(`The server returned an unreadable response (${response.status}).`)
        } 
        if(!response.ok||data.error) throw createResponseError(response, data);
        return data.success; 
    };
    const post = (url,body) => fetch(url,{
        method:'POST',
        body,
        headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}
    }).then(readResponse);
    const guidance = row => {
        if(row.issue_category) return row;
        if(row.status===403||row.status===401) return {...row,issue_category:'Access restricted',severity:'review',confidence:'Needs review',explanation:'Access was denied. This may be intentional or caused by bot protection.',recommended_action:'Review permissions, crawler restrictions, and security rules before changing anything.'};
        if(row.status>=500) return {...row,issue_category:'Server error',severity:'high',confidence:'Confirmed',explanation:'The website server could not serve this resource successfully.',recommended_action:'Investigate application errors, server logs, hosting capacity, and maintenance status.'};
        if(row.type==='HREF'||row.type==='PAGE') return {...row,issue_category:'Broken page link',severity:'high',confidence:'Confirmed',explanation:'Visitors may be unable to reach this page.',recommended_action:'Update the link, restore the page, or redirect it to a working page.'};
        if(row.type==='IMG') return {...row,issue_category:'Missing image',severity:'medium',confidence:'Confirmed',explanation:'Part of the website may not display correctly.',recommended_action:'Restore or replace the image and update its reference.'};
        return {...row,issue_category:'Other failed request',severity:'review',confidence:'Needs review',explanation:'This resource could not be checked successfully.',recommended_action:'Retry the request and investigate it if the problem continues.'};
    };
    const addSummaryCard = (container,label,value,description,priority='') => {
        const card=document.createElement('div');card.className=priority?'issue-card':'health-metric';
        const labelElement=document.createElement('span');labelElement.textContent=label;card.appendChild(labelElement);
        const number=document.createElement('strong');number.textContent=value;card.appendChild(number);
        if(description){const text=document.createElement('p');text.textContent=description;card.appendChild(text)}
        if(priority){const badge=document.createElement('span');badge.className=`priority priority-${priority.toLowerCase()}`;badge.textContent=priority;card.appendChild(badge)}
        container.appendChild(card);
    };
    const poll = async jobToken => {
        let failedPolls=0;
        for (;;) {
            let job;
            try {
                job = await fetch(
                    `/business-tools/status/${encodeURIComponent(jobToken)}?t=${Date.now()}`,
                    {
                        cache:'no-store',
                        headers:{
                            Accept:'application/json',
                            'X-Requested-With':'XMLHttpRequest',
                            'Cache-Control':'no-cache'
                        }
                    }).then(readResponse);
                failedPolls=0
            } catch (error) {
                failedPolls+=1;
                if(failedPolls>=4) throw error;
                showStatus('The connection was interrupted. Reconnecting…');
                await wait(2000);
                continue;
            }
            console.log(job.message);
            showStatus(job.message||'Crawling website…');
            if(job.status==='complete') return job;
            if(job.status==='failed') throw new Error(job.message||'The crawl failed.');
            await wait(100);
        }
    };
    const renderPreview = data => {
        document.querySelector('#preview-token').value=data.token;
        const download=document.querySelector('#preview-download');download.href=data.preview_download;download.hidden=false;
        const isErrors=data.tool==='http-errors';
        const rows=isErrors?data.rows.map(guidance):data.rows;
        if(isErrors){
            const summary=document.querySelector('#health-summary');summary.hidden=false;
            let domain=data.url;try{domain=new URL(data.url).hostname}catch(error){}
            document.querySelector('#health-report-domain').textContent=domain;
            const resourcesChecked=data.resources_checked??data.pages_crawled;
            const working=data.working_resources??Math.max(0,resourcesChecked-data.errors_found);
            const metrics=document.querySelector('#health-metrics');metrics.textContent='';
            addSummaryCard(metrics,'Pages scanned',data.pages_crawled);
            addSummaryCard(metrics,'Resources checked',resourcesChecked);
            addSummaryCard(metrics,'Working resources',working);
            addSummaryCard(metrics,'Issues discovered',data.errors_found);
            addSummaryCard(metrics,'Successful resource requests',`${data.success_rate??(resourcesChecked?((working/resourcesChecked)*100).toFixed(1):100)}%`);
            const counts=data.issue_summary||{
                server_errors:rows.filter(row=>row.issue_category==='Server error').length,
                broken_page_links:rows.filter(row=>row.issue_category==='Broken page link').length,
                missing_images:rows.filter(row=>row.issue_category==='Missing image').length,
                other_failed_requests:rows.filter(row=>!['Server error','Broken page link','Missing image'].includes(row.issue_category)).length
            };
            const issues=document.querySelector('#issue-summary');issues.textContent='';
            addSummaryCard(issues,'Server errors',counts.server_errors,'Some website resources could not be served successfully.','High');
            addSummaryCard(issues,'Broken page links',counts.broken_page_links,'Visitors may be unable to reach important pages.','High');
            addSummaryCard(issues,'Missing images',counts.missing_images,'Parts of your website may not display correctly.','Medium');
            addSummaryCard(issues,'Other failed requests',counts.other_failed_requests,'These resources require further investigation.','Review');
            document.querySelector('#repair-cta').hidden=false;
        }
        document.querySelector('#result-title').textContent=isErrors?'HTTP errors found':'Pages discovered';
        document.querySelector('#result-count').textContent=isErrors
            ? `${data.errors_found} issues across ${data.affected_references||data.errors_found} references · ${data.pages_crawled} pages crawled`
            : `${data.pages_crawled} pages`;
        document.querySelector('#result-head').innerHTML=isErrors
            ? '<tr><th>Issue</th><th>What it means</th><th>URL</th><th>Found on</th><th>Priority</th><th>Confidence</th><th>Recommended action</th></tr>'
            : '<tr><th>URL</th><th>Last modified</th></tr>';
        const tbody=document.querySelector('#result-body'); tbody.textContent='';
        rows.slice(0,Number(workspace.dataset.previewLimit)).forEach(row=>{
            const tr=document.createElement('tr');
            const values=isErrors?[`${row.issue_category}${row.status?` (${row.status})`:''}`,row.explanation,row.url,row.found_on,row.severity,row.confidence,row.recommended_action]:[row.url,row.last_modified||'—'];
            values.forEach((value,index)=>{
                const td=document.createElement('td');
                if(isErrors&&index===3) renderFoundOnCell(td,value);
                else td.textContent=value||'—';
                tr.appendChild(td);
            });
            tbody.appendChild(tr);
        });
        status.hidden=true; 
        results.hidden=false; 
        scrollToWithOffset(results);
    };
    runForm.addEventListener('submit',async event=>{
        event.preventDefault();
        const button = runForm.querySelector('button');
        button.disabled = true;
        results.hidden = true;
        showStatus('Submitting your crawl…');
        const payload = new FormData(runForm);
        payload.append('tool',workspace.dataset.businessTool);
        try{
            const started = await post('/business-tools/run',payload);
            const completed = await poll(started.job_token);
            renderPreview(completed.result);
        }catch(error){
            if (!showCrawlRateLimitCountdown(status, error, button)) showStatus(error.message,true);
        }finally{
            if (!status._crawlCountdownTimer) button.disabled = false;
        }
    });
    unlockForm.addEventListener('submit',async event=>{
        event.preventDefault();
        const button=unlockForm.querySelector('button');
        button.disabled=true;
        button.textContent='Submitting…';
        showStatus('Submitting your full report request…');
        try{
            const response=await post('/business-tools/unlock',new FormData(unlockForm));
            showStatus(response.message);
            unlockForm.hidden=true;
            button.textContent='Request received';
        }catch(error){
            showStatus(error.message,true);
            // status.scrollIntoView({behavior:'smooth'});
            scrollToWithOffset(status);
            button.disabled=false;
            button.textContent='Email me the full report';
        }
    });
})();

// Sitemap generator integration using the same asynchronous job flow as the
// HTTP error checker, with sitemap-specific progress and result rendering.
const initializeSitemapScanner = () => {
    const form = document.querySelector('#sitemapScanForm');
    if (!form || form.dataset.scannerInitialized === 'true') return;
    form.dataset.scannerInitialized = 'true';
    const element = id => document.getElementById(id);
    const wait = milliseconds => new Promise(resolve => setTimeout(resolve, milliseconds));
    let canceled = false;

    const readResponse = async response => {
        let payload;
        try { payload = await response.json(); }
        catch { throw new Error(`The server returned an unreadable response (${response.status}).`); }
        if (!response.ok || payload.error) throw createResponseError(response, payload);
        return payload.success;
    };
    const post = (url, body) => fetch(url, {method:'POST',body,headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}}).then(readResponse);
    const updateProgress = (percent, message) => {
        const bounded = Math.max(0, Math.min(100, Math.round(percent)));
        element('sitemapProgressFill').style.width = `${bounded}%`;
        element('sitemapProgressBar').setAttribute('aria-valuenow', bounded);
        element('sitemapProgressText').textContent = message;
    };
    const poll = async token => {
        let failures = 0;
        while (!canceled) {
            try {
                const job = await fetch(`/business-tools/status/${encodeURIComponent(token)}?t=${Date.now()}`, {cache:'no-store',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest','Cache-Control':'no-cache'}}).then(readResponse);
                failures = 0;
                const progress = job.progress || {};
                const scanned = Number(progress.pages_crawled || 0), maximum = Number(progress.max_pages || 50);
                updateProgress(maximum ? scanned / maximum * 100 : 0, job.message || `Scanned ${scanned} pages.`);
                if (job.status === 'complete') return job.result;
                if (job.status === 'failed') throw new Error(job.error || job.message || 'The sitemap scan failed.');
            } catch (error) {
                if (++failures >= 4) throw error;
                updateProgress(Number(element('sitemapProgressBar').getAttribute('aria-valuenow')), 'The connection was interrupted. Reconnecting…');
            }
            await wait(1000);
        }
        throw new DOMException('The status request was canceled. The server may still finish the scan.', 'AbortError');
    };
    const render = data => {
        const rows = Array.isArray(data.rows) ? data.rows : [];
        element('sitemapReportToken').value = data.token || '';
        element('sitemapReportUrl').textContent = data.url || '';
        const pagesInSitemap = Number(data.pages_in_sitemap ?? rows.length);
        // element('sitemapResultCount').textContent = `${pagesInSitemap} pages included`;
        element('sitemapCoverageNotice').textContent = data.has_more
            ? `The generator reached its ${data.limit || data.pages_crawled || pagesInSitemap}-page crawl limit while more pages remained. Download the generated sitemap below, or fill out the form to contact Skale about a complete sitemap.`
            : `Your sitemap contains all ${pagesInSitemap} public ${pagesInSitemap === 1 ? 'page' : 'pages'} discovered during this crawl and is ready to download.`;
        element('sitemapFullReportCard').hidden = !data.has_more;
        const download = element('sitemapDownload');
        download.href = data.preview_download || '#';
        download.hidden = !data.preview_download;
        element('sitemapResults').hidden = false;
        if (window.AOS?.refreshHard) window.AOS.refreshHard();
        // element('sitemapResults').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',block:'start'});
        scrollToWithOffset(element('sitemapResults'));
    };
    form.addEventListener('submit',async event=>{
        event.preventDefault();
        const message=element('sitemapScanMessage');
        const button=element('sitemapScanButton');
        const progress=element('sitemapProgressSection');
        message.textContent='';
        message.hidden=true;
        element('sitemapResults').hidden=true;

        const payload=new FormData(form);
        payload.append('tool',form.dataset.tool || 'xml-sitemap');
        try{
            payload.set('url', normalizeWebsiteUrl(payload.get('url')));
        }catch(error){
            message.textContent=error.message;
            message.hidden=false;
            scrollToWithOffset(message);
            return;
        }

        button.disabled=true;
        progress.hidden=false;
        canceled=false;
        skaleTrackGa4('website_scan_started', {
            tool_name: 'xml_sitemap_generator',
            scan_status: 'started',
        });
        updateProgress(0,'Submitting your sitemap scan…');
        scrollToWithOffset(progress);

        try{
            const started=await post('/business-tools/run',payload);
            const result=await poll(started.job_token);
            progress.hidden=true;
            message.hidden=true;
            message.textContent='';
            updateProgress(100,'Sitemap scan complete.');
            render(result);
            skaleTrackGa4('website_scan_completed', {
                tool_name: 'xml_sitemap_generator',
                scan_status: 'completed',
            });
        }
        catch(error){
            message.hidden=false;
            if (!showCrawlRateLimitCountdown(message,error,button)) {
                message.textContent=error.name==='AbortError'?error.message:`We couldn't complete your website scan. Please check the website address and try again.`;
                scrollToWithOffset(message);
                if (error.name !== 'AbortError') {
                    skaleTrackGa4('website_scan_failed', {
                        tool_name: 'xml_sitemap_generator',
                        scan_status: 'failed',
                    });
                }
            }
        }
        finally{
            progress.hidden=true;
            if (!message._crawlCountdownTimer) button.disabled=false;
        }
    });
    element('sitemapCancelScan').addEventListener('click',()=>{canceled=true});
    element('sitemapReportForm').addEventListener('submit',async event=>{
        event.preventDefault();
        const button=event.submitter;
        button.disabled=true;
        element('sitemapReportMessage').textContent='';
        element('sitemapReportMessage').hidden = true;
        try{
            const response=await post('/business-tools/unlock',new FormData(event.currentTarget));
            element('sitemapReportMessage').textContent=response.message;
            element('sitemapReportMessage').hidden = false;
            button.hidden=true;
            skaleSetLeadSource('xml_sitemap_generator');
            skaleTrackGa4('generate_lead', {
                tool_name: 'xml_sitemap_generator',
            });
        }
        catch(error){
            element('sitemapReportMessage').textContent=error.message;
            element('sitemapReportMessage').hidden = false;
        }
        finally{button.disabled=false;}
    });
    element('sitemapDownload').addEventListener('click', () => {
        skaleTrackGa4('tool_download', {
            tool_name: 'xml_sitemap_generator',
            download_type: 'xml_sitemap',
        });
    });
};

initializeSitemapScanner();
window.addEventListener('skale:page-view', initializeSitemapScanner);

// Integration for the redesigned template. The commented reference implementation
// above is intentionally retained for comparison and future reuse.
const initializeHttpErrorScanner = () => {
    const scanForm = document.querySelector('#scanForm');
    if (!scanForm || scanForm.dataset.scannerInitialized === 'true') return;
    scanForm.dataset.scannerInitialized = 'true';
    const element = id => document.getElementById(id);
    const wait = milliseconds => new Promise(resolve => setTimeout(resolve, milliseconds));
    let report = null;
    let pollingCanceled = false;

    const readResponse = async response => {
        let payload;
        try { payload = await response.json(); }
        catch { throw new Error(`The server returned an unreadable response (${response.status}).`); }
        if (!response.ok || payload.error) throw createResponseError(response, payload);
        return payload.success;
    };
    const post = (url, body) => fetch(url, {method:'POST', body, headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}}).then(readResponse);
    const updateProgress = (percent, message) => {
        const bounded = Math.max(0, Math.min(100, Math.round(percent)));
        element('progressFill').style.width = `${bounded}%`;
        element('progressBar').setAttribute('aria-valuenow', bounded);
        element('progressText').textContent = message;
    };
    const poll = async token => {
        let failures = 0;
        while (!pollingCanceled) {
            try {
                const job = await fetch(`/business-tools/status/${encodeURIComponent(token)}?t=${Date.now()}`, {cache:'no-store',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest','Cache-Control':'no-cache'}}).then(readResponse);
                failures = 0;
                const progress = job.progress || {};
                const scanned = Number(progress.pages_crawled || 0), maximum = Number(progress.max_pages || 50);
                updateProgress(maximum ? scanned / maximum * 100 : 0, job.message || `Scanned ${scanned} pages.`);
                if (job.status === 'complete') return job.result;
                if (job.status === 'failed') throw new Error(job.error || job.message || 'The crawl failed.');
            } catch (error) {
                if (++failures >= 4) throw error;
                updateProgress(Number(element('progressBar').getAttribute('aria-valuenow')), 'The connection was interrupted. Reconnecting…');
            }
            await wait(1000);
        }
        throw new DOMException('The status request was canceled. The server may still finish the crawl.', 'AbortError');
    };
    const normalizeFinding = row => ({
        status:Number(row.status || 0), label:row.issue_category || (row.status ? `HTTP ${row.status}` : 'Unverified request'),
        url:row.url || '', source:row.found_on || '—', action:row.recommended_action || 'Review the response and verify the resource manually.',
        priority:row.severity || 'review', explanation:row.explanation || row.status_text || row.error || 'The request was unsuccessful.',
        severity:row.severity || ''
    });
    const visibleFindings = () => {
        const filter = element('filter').value, query = element('searchResults').value.trim().toLowerCase();
        return report.findings.filter(row => {
            const status = String(row.status || '');
            const isWarning=row.severity==='warning'||row.priority==='warning'||[401,403,429].includes(row.status)||status==='0'||/^3/.test(status);
            const isSuccess=row.severity==='success'||row.priority==='success';
            const matchesFilter = filter === 'all'
                || (filter === '4' && status.startsWith('4'))
                || (filter === '5' && status.startsWith('5'))
                || (filter === 'warning' && isWarning)
                || (filter === 'success' && isSuccess)
                || (filter === 'other' && !/^[345]/.test(status));
            return matchesFilter && [row.label,row.url,row.source,row.explanation,row.action].join(' ').toLowerCase().includes(query);
        });
    };
    const renderRows = () => {
        const rows = visibleFindings(), body = element('resultRows');
        body.replaceChildren();
        rows.forEach(row => {
            const tr = document.createElement('tr'), issue = row.status ? `${row.label} (${row.status})` : row.label;
            const status=String(row.status||'');
            tr.className=row.severity==='success'||row.priority==='success'
                ? 'result-success'
                : row.severity==='warning'||row.priority==='warning'||/^3/.test(status)||[0,401,403,429].includes(row.status)
                    ? 'result-warning'
                    : 'result-error';
            [issue,row.url,row.source,row.action].forEach((value,index) => {
                const td=document.createElement('td');
                if(index===2) renderFoundOnCell(td,value);
                else td.textContent=value;
                tr.appendChild(td);
            });
            body.appendChild(tr);
        });
        element('emptyResults').hidden = rows.length > 0;
    };
    const renderReport = data => {
        const attempted=Number(data.pages_attempted ?? data.pages_crawled ?? 0);
        const failedPages=(data.rows || []).filter(row=>row.type==='PAGE' && (Number(row.status || 0) === 0 || Number(row.status) >= 300)).length;
        const inspected=Number(data.pages_inspected ?? Math.max(0,attempted-failedPages));
        const resourcesChecked=Number(data.resources_checked ?? inspected);
        const normalized=(data.rows || []).map(normalizeFinding);
        const findings=normalized.filter(row=>row.severity!=='success');
        const successful=normalized.filter(row=>row.severity==='success');
        const confirmed=Number(data.confirmed_issues ?? findings.filter(row=>row.priority==='high'||row.priority==='medium').length);
        const unverified=Number(data.unverified_requests ?? Math.max(0,findings.length-confirmed));
        report={id:data.token,url:data.url,hasMore:Boolean(data.has_more),download:data.preview_download,findings:normalized};
        element('reportToken').value=data.token || '';
        element('reportUrl').textContent=data.url || '';
        element('pagesCount').textContent=attempted;
        element('resourceCount').textContent=resourcesChecked;
        element('successCount').textContent=confirmed;
        element('issueCount').textContent=unverified;
        const inconclusive=attempted > 0 && inspected === 0;
        const timedOut=(data.rows || []).some(row=>/timed?\s*out|timeout/i.test(`${row.error || ''} ${row.issue_category || ''}`));
        element('reportHeading').textContent=inconclusive?'We couldn’t fully inspect your website.':'Your website error report';
        element('coverageNotice').textContent=inconclusive
            ? `${timedOut?'The website did not respond before the request timed out.':'The website did not return a response the scanner could inspect.'} This doesn’t necessarily mean your website is broken. Temporary network issues, hosting restrictions, or crawler access can prevent an inspection.`
            : report.hasMore?'The free scan limit was reached. Additional discovered pages remain unchecked.':'All discovered pages were attempted, and the successfully inspected total is shown below. This does not guarantee every page on your website was discovered.';
        element('fullReportCard').hidden=!report.hasMore;
        element('tryAgain').hidden=!inconclusive;
        element('recommendationHeading').textContent=inconclusive?'What should you do next?':'What should you fix first?';
        element('recommendation').textContent=inconclusive?'Try again. If the problem continues, check whether your hosting or security tools restrict automated crawlers.':report.findings.some(row=>row.priority==='high')?'Start with high-priority server errors and broken links, then verify requests marked for review.':report.findings.length?'Review the findings below. Verify blocked or unconfirmed requests before making changes.':'No HTTP issues were reported. Other performance, usability, or functional problems may still exist.';
        const noErrors=findings.length===0&&!inconclusive&&successful.length>0;
        element('noErrorsNotice').hidden=!noErrors;
        const helpCtaText=report.hasMore
            ?'Get My Complete Website Report'
            :inconclusive||unverified>0&&confirmed===0
                ?'Help Me Diagnose My Website'
                :confirmed>0
                    ?'Help Me Fix These Issues'
                    :'Explore Other Website Improvements';
        element('helpHeading').textContent=report.hasMore
            ?'Want the complete picture?'
            :inconclusive||unverified>0&&confirmed===0
                ?'Need help diagnosing this problem?'
                :confirmed>0
                    ?'Found problems? Let’s get them fixed.'
                    :'Want a deeper website review?';
        element('helpCopy').textContent=report.hasMore
            ?'Request a complete crawl and detailed findings for the rest of your website.'
            :inconclusive
                ?'Skale can help determine whether crawler access, hosting, or a temporary network issue prevented the inspection.'
                :confirmed>0
                    ?'You may not need a new website. Targeted repairs can make a meaningful difference.'
                    :unverified>0
                        ?'Some requests could not be confirmed. Skale can help verify what happened and whether action is needed.'
                        :'Explore performance, usability and conversion opportunities beyond HTTP responses.';
        const helpUrl=new URL('/contact',window.location.origin);
        if(report.id)helpUrl.searchParams.set('report_id',report.id);
        element('helpLink').href=helpUrl.href;
        element('helpLink').textContent=helpCtaText;
        element('helpLink').setAttribute('aria-label',helpCtaText);
        renderRows();
        element('results').hidden=false;
        if(window.AOS?.refreshHard)window.AOS.refreshHard();
        setTimeout(()=>scrollToWithOffset(element('results')),50);
        // element('results').scrollIntoView({
        //     behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',
        //     block: 'start'
        // });
    };
    scanForm.addEventListener('submit', async event => {
        event.preventDefault();element('scanMessage').textContent='';
        element('scanFailureCta').hidden=true
        element('results').hidden=true;
        element('scanButton').disabled=true;
        element('progressSection').hidden=false;
        pollingCanceled=false;
        skaleTrackGa4('website_scan_started', {
            tool_name: 'http_error_checker',
            scan_status: 'started',
        });
        updateProgress(0,'Submitting your crawl…');
        // element('progressSection').scrollIntoView({
        //     behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',
        //     block:'start'
        // });
        scrollToWithOffset(element('progressSection'));
        const payload=new FormData(scanForm);
        payload.append('tool',scanForm.dataset.tool || 'http-errors');
        try {
            payload.set('url', normalizeWebsiteUrl(payload.get('url')));
            const started=await post('/business-tools/run',payload);
            renderReport(await poll(started.job_token));
            updateProgress(100,'Scan complete.');
            skaleTrackGa4('website_scan_completed', {
                tool_name: 'http_error_checker',
                scan_status: 'completed',
            });
        }
        catch(error){
            const message=element('scanMessage');
            const button=element('scanButton');
            if (!showCrawlRateLimitCountdown(message,error,button)) {
                message.textContent=error.name==='AbortError'?error.message:`Unable to complete the scan: ${error.message}`;
                if (error.name !== 'AbortError') element('scanFailureCta').hidden=false;
                if (error.name !== 'AbortError') {
                    skaleTrackGa4('website_scan_failed', {
                        tool_name: 'http_error_checker',
                        scan_status: 'failed',
                    });
                }
            }
        }
        finally{
            const message=element('scanMessage');
            if (!message._crawlCountdownTimer) element('scanButton').disabled=false;
            element('progressSection').hidden=true;
        }
    });
    element('cancelScan').addEventListener('click',()=>{pollingCanceled=true});
    element('tryAgain').addEventListener('click',()=>{
        // scanForm.scrollIntoView({
        //     behavior:'smooth',
        //     block:'center'
        // });
        scrollToWithOffset(scanForm);
    });
    element('website').focus();
    element('filter').addEventListener('change',renderRows);
    element('searchResults').addEventListener('input',renderRows);
    element('downloadCsv').addEventListener('click',()=>{
        if(report?.download) {
            skaleTrackGa4('tool_download', {
                tool_name: 'http_error_checker',
                download_type: 'csv',
            });
            window.location.assign(report.download)
        }
    });
    element('print').addEventListener('click',()=>{
        if(!report) return;
        skaleTrackGa4('tool_download', {
            tool_name: 'http_error_checker',
            download_type: 'pdf',
        });
        const filter=element('filter');
        const search=element('searchResults');
        const previousFilter=filter.value;
        const previousSearch=search.value;
        filter.value='all';
        search.value='';
        renderRows();
        element('printReportDate').textContent=`Generated ${new Intl.DateTimeFormat('en-US',{dateStyle:'long',timeStyle:'short'}).format(new Date())}`;
        const restore=()=>{
            filter.value=previousFilter;
            search.value=previousSearch;
            renderRows();
            window.removeEventListener('afterprint',restore);
        };
        window.addEventListener('afterprint',restore);
        window.print();
    });
    element('reportForm').addEventListener('submit',async event=>{
        event.preventDefault();const button=event.submitter;button.disabled=true;element('reportMessage').textContent='';
        try{
            const response=await post('/business-tools/unlock',new FormData(event.currentTarget));
            element('reportMessage').textContent=response.message;
            button.hidden=true;
            skaleSetLeadSource('http_error_checker');
            skaleTrackGa4('generate_lead', {
                tool_name: 'http_error_checker',
            });
        }
        catch(error){element('reportMessage').textContent=error.message;}
        finally{button.disabled=false;}
    });
};

function scrollToWithOffset(element) {
  const offset = document.querySelector('.navbar').getBoundingClientRect().bottom;
  const elementPosition = element.getBoundingClientRect().top;
  const offsetPosition = elementPosition + window.scrollY - offset;

//   setTimeout(()=>{
    window.scrollTo({
        top: offsetPosition,
        // behavior: 'smooth'
        behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',
    });
//   }, 50);
}

initializeHttpErrorScanner();
window.addEventListener('skale:page-view', initializeHttpErrorScanner);

/* ROI calculator */
const initializeRoiCalculator = () => {
    const form = document.getElementById('roiForm');

    if (!form || form.dataset.roiInitialized === 'true') return;

    form.dataset.roiInitialized = 'true';

    const money = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0
    });
    const num = new Intl.NumberFormat('en-US', {
        maximumFractionDigits: 1
    });
    let report = null;
    let calculatorStarted = false;
    let calculatorCompleted = false;

    function calculate() {
        if (!form.checkValidity()) {
            report = null;
            $('#invalid').removeClass('d-none');
            $('#results').addClass('d-none');
            $('#download,#print').prop('disabled', true);
            return;
        }
        if (calculatorStarted && !calculatorCompleted) {
            calculatorCompleted = true;
            skaleTrackGa4('calculator_completed', {
                tool_name: 'automation_roi_calculator',
                calculation_status: 'valid',
            });
        }
        $('#invalid').addClass('d-none');
        $('#results').removeClass('d-none');
        $('#download,#print').prop('disabled', false);
        const v = {};

        $('.calc-input').each(function() {
            v[this.id] = this.valueAsNumber;
        });

        const baseHours = v.staff * v.hours * v.weeks,
            base = baseHours * v.rate,
            recovered = baseHours * v.percent / 100,
            gross = recovered * v.rate,
            value = gross * v.realization / 100,
            remaining = base - gross,
            unrealized = gross - value,
            costs = v.setup + 12 * v.monthly,
            net = value - costs,
            monthlyNet = value / 12 - v.monthly;

        const roi = costs > 0 ? num.format(net / costs * 100) + '%' : 'N/A (zero cost)';
        const payback = monthlyNet > 0 ? num.format(v.setup / monthlyNet) + ' months' : (v.setup === 0 && monthlyNet === 0 ? 'N/A' : 'Not reached');

        $('#savedHours').text(num.format(recovered));
        $('#monthlyHours').text(num.format(recovered / 12));
        $('#annualValue,#realized').text(money.format(value));
        $('#net').text(money.format(net)).toggleClass('text-danger', net < 0).toggleClass('text-success', net > 0);
        $('#roi').text(roi);
        $('#payback').text(payback);
        $('#remaining').text(money.format(remaining));
        $('#unrealized').text(money.format(unrealized));

        $('#totalCost').text(money.format(costs));
        [
            [remaining, '#remainingBar'],
            [unrealized, '#unrealizedBar'],
            [value, '#valueBar']
        ].forEach(([x, id]) => $(id).css('width', (base ? x / base * 100 : 0) + '%'));

        $('#costChart').attr('aria-label', 'Remaining manual labor ' + money.format(remaining) + ', unrealized recovered value ' + money.format(unrealized) + ', realized labor value ' + money.format(value));
        $('#insight').text(net > 0 ? 'Under these assumptions, the modeled first-year labor value exceeds the investment. Validate the workflow and costs before proceeding.' : net < 0 ? 'Under these assumptions, the investment does not recover its costs in the first year. Consider a smaller scope or a different workflow.' : 'Under these assumptions, the modeled first-year value equals costs.');

        report = [
            ['Skale Business Automation ROI Calculator', 'Planning estimate'],
            ['Workflow', $('#workflow').val() || 'Not specified'],
            ['Employees', v.staff],
            ['Weekly hours per employee', v.hours],
            ['Hourly labor cost USD', v.rate],
            ['Working weeks', v.weeks],
            ['Automation percentage', v.percent],
            ['Realization percentage', v.realization],
            ['Implementation cost USD', v.setup],
            ['Monthly ongoing cost USD', v.monthly],
            ['Annual hours recovered', recovered],
            ['Annual realized labor value USD', value],
            ['First-year costs USD', costs],
            ['First-year net value USD', net],
            ['First-year ROI', roi],
            ['Payback', payback],
            ['Note', 'Recovered labor value is not necessarily cash savings. Benefits assumed immediate and constant.']
        ];

        const summary = report
            .filter(([label]) => label !== 'Skale Business Automation ROI Calculator')
            .map(([label, value]) => label + ': ' + value)
            .join('\n');

        try {
            sessionStorage.setItem('skaleAutomationRoi', JSON.stringify({
                workflow: $('#workflow').val() || 'Not specified',
                summary
            }));
        } catch (error) {
            // The calculator remains usable when browser storage is unavailable.
        }
    }

    $(form).on('submit', e => e.preventDefault());
    $(form).on('input change', function() {
        if (!calculatorStarted) {
            calculatorStarted = true;
            skaleTrackGa4('calculator_started', {
                tool_name: 'automation_roi_calculator',
            });
        }
        calculate();
    });
    $(form).on('reset', () => {
        calculatorStarted = false;
        calculatorCompleted = false;
        try {
            sessionStorage.removeItem('skaleAutomationRoi');
        } catch (error) {
            // Storage may be unavailable in privacy-restricted browsers.
        }
        setTimeout(calculate, 0);
    });
    $('#print').on('click', () => {
        calculate();
        skaleTrackGa4('tool_download', {
            tool_name: 'automation_roi_calculator',
            download_type: 'pdf',
        });
        const printDate = document.getElementById('printReportDate');
        if (printDate) {
            printDate.textContent = `Generated ${new Intl.DateTimeFormat('en-US', {
                dateStyle: 'long',
                timeStyle: 'short'
            }).format(new Date())}`;
        }
        window.print();
    });
    $('#roiAssessmentLink').on('click', () => {
        skaleSetLeadSource('automation_roi_calculator');
        skaleTrackGa4('tool_service_cta_click', {
            tool_name: 'automation_roi_calculator',
            cta_location: 'roi_assessment',
        });
        if (!report) return;
        const summary = report
            .filter(([label]) => label !== 'Skale Business Automation ROI Calculator')
            .map(([label, value]) => label + ': ' + value)
            .join('\n');
        try {
            sessionStorage.setItem('skaleAutomationRoi', JSON.stringify({
                workflow: $('#workflow').val() || 'Not specified',
                summary
            }));
        } catch (error) {
            // Storage may be unavailable in privacy-restricted browsers.
        }
    });

    $('#download').on('click', function() {
        if (!report) return;
        skaleTrackGa4('tool_download', {
            tool_name: 'automation_roi_calculator',
            download_type: 'csv',
        });
        const csv = report.map(row => row.map(cell => '"' + String(cell).replace(/"/g, '""') + '"').join(',')).join('\r\n');
        const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], {
            type: 'text/csv;charset=utf-8;'
        }));

        const a = document.createElement('a');

        a.href = url;
        a.download = 'skale-automation-roi.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    calculate();
};

initializeRoiCalculator();
window.addEventListener('skale:page-view', initializeRoiCalculator);

const initializeRoiContactHandoff = () => {
    const form = document.getElementById('contactForm');

    if (!form) return;

    let handoff = null;
    try {
        handoff = JSON.parse(sessionStorage.getItem('skaleAutomationRoi') || 'null');
    } catch (error) {
        handoff = null;
    }

    if (!handoff?.summary) return;

    const summaryInput = form.querySelector('[name="calculator_summary"]');
    const sourceInput = form.querySelector('[name="calculator_source"]');
    const workflowInput = form.querySelector('[name="calculator_workflow"]');

    if (summaryInput) summaryInput.value = handoff.summary;
    if (sourceInput) sourceInput.value = 'Automation ROI Calculator';
    if (workflowInput) workflowInput.value = handoff.workflow || 'Not specified';

    const interest = form.querySelector('[name="interest"]');
    if (interest) {
        Array.from(interest.options).forEach(option => {
            if (option.textContent.trim() === 'Automation & IT Solutions') {
                interest.value = option.value;
            }
        });
    }

    const existingNotice = form.querySelector('[data-roi-handoff]');
    if (existingNotice) return;

    const notice = document.createElement('div');
    notice.className = 'col-12 alert alert-info mb-0 small';
    notice.dataset.roiHandoff = 'true';
    notice.textContent = 'Automation ROI Calculator results are included with this inquiry.';
    form.querySelector('.row.g-3.p-0')?.prepend(notice);
};

initializeRoiContactHandoff();
window.addEventListener('skale:page-view', initializeRoiContactHandoff);
