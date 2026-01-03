# Pesapal Payment Integration Setup

This guide will help you configure the Pesapal payment integration for the NALEPO donation system.

## Prerequisites

1. A Pesapal account (sign up at [https://www.pesapal.com](https://www.pesapal.com))
2. Access to your Pesapal API credentials

## Setup Steps

### 1. Get Your Pesapal API Credentials

#### For Sandbox (Testing):
1. Log in to your Pesapal account
2. Navigate to **Dashboard** → **API Integration**
3. Find your **Sandbox Consumer Key** and **Sandbox Consumer Secret**

#### For Live (Production):
1. Log in to your Pesapal account
2. Navigate to **Dashboard** → **API Integration**
3. Find your **Live Consumer Key** and **Live Consumer Secret**

### 2. Configure Your .env File

The `.env` file has already been created from `.env.example`. Now you need to update it with your actual credentials:

1. Open the `.env` file in the root directory of your project
2. Update the following values:

```env
# For testing, use 'sandbox'. For production, use 'live'
PESAPAL_ENVIRONMENT=sandbox

# Replace these with your actual Pesapal credentials
PESAPAL_SANDBOX_CONSUMER_KEY=your_actual_sandbox_key_here
PESAPAL_SANDBOX_CONSUMER_SECRET=your_actual_sandbox_secret_here

# For production use
PESAPAL_LIVE_CONSUMER_KEY=your_actual_live_key_here
PESAPAL_LIVE_CONSUMER_SECRET=your_actual_live_secret_here

# Update this to your actual domain
APP_URL=https://nalepoorga.com

# This will be auto-generated from APP_URL
PESAPAL_CALLBACK_URL=${APP_URL}/payment-callback.php
```

### 3. Register Your IPN (Instant Payment Notification) URL

Pesapal needs to know where to send payment notifications:

1. Log in to your Pesapal dashboard
2. Go to **API Integration** → **IPN Settings**
3. Register your callback URL: `https://your-domain.com/payment-callback.php`
4. Select **GET** as the notification method

**Note:** The system will also attempt to register the IPN automatically when processing the first payment.

### 4. Test the Integration

#### Using Sandbox Mode:
1. Set `PESAPAL_ENVIRONMENT=sandbox` in your `.env` file
2. Use your sandbox credentials
3. Make a test donation through your website
4. Use Pesapal's test card numbers (available in their documentation)

#### Common Test Scenarios:
- **Successful Payment**: Use test card `4111 1111 1111 1111`
- **Failed Payment**: Use test card `4000 0000 0000 0002`

### 5. Switch to Production

When you're ready to accept real payments:

1. Update `.env`:
   ```env
   PESAPAL_ENVIRONMENT=live
   ```
2. Ensure your live credentials are set correctly
3. Update `APP_URL` to your production domain
4. Set `$show_debug = false` in `process-donation.php` line 42

## Troubleshooting

### "Payment System Error" with Configuration Message

**Cause:** Pesapal credentials are not set or still have placeholder values.

**Solution:**
- Check your `.env` file
- Ensure you've replaced all `your_*_here` placeholders with actual values
- Verify credentials are correct for the environment you're using (sandbox/live)

### "Failed to get access token"

**Cause:** Invalid credentials or network issue.

**Solution:**
- Double-check your Consumer Key and Consumer Secret
- Ensure you're using the correct credentials for your environment (sandbox vs live)
- Check your internet connection
- Verify Pesapal service status

### "Failed to register IPN"

**Cause:** Invalid callback URL or IPN already registered.

**Solution:**
- Ensure `APP_URL` in `.env` is correct and accessible from the internet
- Check that your server allows incoming connections
- Manually register IPN in Pesapal dashboard

### Payment Completes but Callback Doesn't Work

**Cause:** Callback URL not accessible or IPN not registered.

**Solution:**
- Verify your callback URL is publicly accessible
- Check server logs for incoming requests
- Ensure no firewall is blocking Pesapal's servers
- Register IPN manually in Pesapal dashboard

## Security Best Practices

1. **Never commit `.env` to version control** - It contains sensitive credentials
2. Keep `.env.example` updated with placeholder values
3. Use HTTPS in production for secure communication
4. Regularly rotate your API credentials
5. Monitor your Pesapal dashboard for suspicious activity

## Support

- **Pesapal Documentation**: [https://developer.pesapal.com](https://developer.pesapal.com)
- **Pesapal Support**: support@pesapal.com
- **NALEPO Technical Issues**: Check error logs in your server

## File Structure

```
/Nalepo
├── .env                          # Your configuration (DO NOT commit)
├── .env.example                  # Template file (safe to commit)
├── includes/
│   ├── env-loader.php           # Environment variable loader
│   ├── pesapal-config.php       # Pesapal configuration
│   └── pesapal-integration.php  # Pesapal API integration
├── process-donation.php         # Handles donation submission
└── payment-callback.php         # Handles payment status updates
```

## Next Steps

1. ✅ `.env` file created
2. ⏳ Add your Pesapal credentials
3. ⏳ Test with sandbox mode
4. ⏳ Switch to live mode when ready

---

**Last Updated:** January 2026
