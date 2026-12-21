# cPanel Python crawler setup

## Local Windows/WAMP development

The local and production environments use the same Flask API and crawler files. Only the API URL, secret, data directory, and startup method differ.

From the project root in PowerShell:

```powershell
python -m venv scripts\business-tools\.venv
scripts\business-tools\.venv\Scripts\python.exe -m pip install -r scripts\business-tools\requirements.txt
scripts\business-tools\start-local.ps1
```

Keep that PowerShell window open while testing the tools. The development API listens on `http://127.0.0.1:5055`.

Verify it in another terminal:

```powershell
Invoke-RestMethod http://127.0.0.1:5055/health
```

The project's ignored `.env.local` must contain:

```text
BUSINESS_TOOLS_API_URL=http://127.0.0.1:5055
BUSINESS_TOOLS_API_KEY=use-a-long-local-development-secret
```

`start-local.ps1` reads the API key directly from `.env.local`, preventing the PHP and Python configurations from getting out of sync. Restart the local Python process after changing the key. Do not use the development secret in production.

## Create the application

1. In cPanel, open **Software → Setup Python App** and choose **Create Application**.
2. Select the newest available Python 3 version.
3. Set **Application root** to `business-tools-api` (outside `public_html`).
4. Choose a URL such as `https://tools-api.example.com/` or `/business-tools-api`.
5. Set **Application startup file** to `app.py`.
6. Set **Application Entry point** to `app`.

   CloudLinux/cPanel generates its own `passenger_wsgi.py` wrapper from these
   values. Do not select `passenger_wsgi.py` as the startup file in that UI: it
   can generate a wrapper that loads itself and fails with
   `RecursionError: maximum recursion depth exceeded`.
7. Set a Passenger log path such as `/home/CPANEL_USER/logs/business-tools-api.log`.

Upload every file from this directory into the application root. Keep the crawler's generated `data` directory private and outside `public_html`.

## Install dependencies

Use the virtual-environment command displayed by cPanel, then run:

```sh
cd ~/business-tools-api
pip install -r requirements.txt
```

Alternatively, use cPanel's **Run Pip Install** action and select `requirements.txt`.

## Environment variables

In **Setup Python App**, add:

```text
BUSINESS_TOOLS_API_KEY=a-long-random-secret
BUSINESS_TOOLS_DATA_DIR=/home/CPANEL_USER/business-tools-api/data
BUSINESS_TOOLS_JOB_WORKERS=2
```

Generate the API key with:

```sh
python -c "import secrets; print(secrets.token_urlsafe(48))"
```

Restart the Python application after changing files or variables.

## Connect the PHP website

Add the matching values to the website's `.env.prod` or production environment:

```text
BUSINESS_TOOLS_API_URL=https://tools-api.example.com
BUSINESS_TOOLS_API_KEY=the-same-long-random-secret
BUSINESS_TOOLS_PREVIEW_LIMIT=50
BUSINESS_TOOLS_HTTP_WORKERS=8
```

Do not upload the development `.env.local` file to production. Symfony loads
`.env.local` with higher precedence than `.env.prod`; if it is present, its
`http://127.0.0.1:5055` API URL and local key override the production values.

Test the public health endpoint:

```sh
curl https://tools-api.example.com/health
```

Expected response:

```json
{"ok":true}
```

The job, status, and report endpoints require the API key and are not public.
