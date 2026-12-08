# Security

## Payment credentials

HashBack credentials are server-side only:

- `HASHBACK_API_KEY` and `HASHBACK_ACCOUNT_ID` live in `.env`.
- Never put them in a `VITE_*` variable. Vite exposes those to the browser.
- Never commit a real key. `.env.example` contains names only.
- Rotate a key immediately if it appears in a commit, a screenshot, a log or a browser bundle.

## What an exposed HashBack key can do

The `account_id` is public and safe to expose. The `api_key` is the secret.

With the key, a person can:

- Send STK push prompts under the charity's account to any phone number.
- Spam or harass numbers, or pair the prompt with a social-engineering call or SMS.
- Burn the account's prompt credit. HashBack charges for every prompt that reaches a phone, even if the payer cancels or ignores it.
- Check transaction status by checkout ID, pull transaction details by M-Pesa receipt, and read the wallet balance.
- Call the B2C withdrawal endpoint. That endpoint also needs a `SecurityCredential` from the portal, which is separate from the API key and was not in this repository. If that credential was never exposed, the key alone should not move money out.

The key cannot complete a payment without the phone owner's M-Pesa PIN. It cannot change the settlement destination without the portal credentials.

HashBack's public documentation is at [hashback.co.ke/documentation](https://www.hashback.co.ke/documentation).

## If a key leaks

1. Revoke the old key in the HashBack dashboard. Creating a new key is not enough if the old one stays active.
2. Review recent STK requests, prompt charges, wallet balance and transactions for unexpected amounts, phone numbers, references or times.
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
- Alert on spikes, repeated failed attempts, unusual amounts and prompt charges.

## Reporting

Email kelvinramsiel@gmail.com with the repository name and a short description. Do not open a public issue for a live secret.
