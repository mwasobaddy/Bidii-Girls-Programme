# Security

## Payment credentials

HashBack credentials are server-side only:

- `HASHBACK_API_KEY` and `HASHBACK_ACCOUNT_ID` live in `.env`.
- Never put them in a `VITE_*` variable. Vite exposes those to the browser.
- Never commit a real key. `.env.example` contains names only.
- Rotate a key immediately if it appears in a commit, a screenshot, a log or a browser bundle.

## What an exposed HashBack key can do

With the key and account ID, a person can:

- Send STK push prompts under the charity's account to any phone number.
- Spam or harass numbers, or pair the prompt with a social-engineering call or SMS.
- Create noise in the transaction log and the support queue.
- Depending on the permissions HashBack grants that key: query transaction data, initiate refunds, change callback settings or reach other account endpoints.

An exposed key does not let someone complete a payment without the phone owner's M-Pesa PIN. It also does not move money to the attacker unless HashBack grants payout or refund permissions to that key.

## If a key leaks

1. Revoke the old key in the HashBack dashboard. Creating a new key is not enough if the old one stays active.
2. Review recent STK requests and transactions for unexpected amounts, phone numbers, references or times.
3. Check the callback URL, IP allowlist, API key scopes and user roles.
4. Rotate any other secret stored beside it.
5. Add or tighten rate limits and monitoring before re-enabling the endpoint.

## Donation endpoint hardening

- Rate limit `/api/mpesa/initiate`. The route currently allows 10 attempts per minute per IP.
- Cap the amount server-side.
- Reject duplicate references.
- Verify the callback signature when the provider spec is available.
- Reconcile the callback amount against the server-side donation, not the client payload.
- Log requests with a masked phone number and the response status.
- Alert on spikes, repeated failed attempts and unusual amounts.

## Reporting

Email kelvinramsiel@gmail.com with the repository name and a short description. Do not open a public issue for a live secret.
