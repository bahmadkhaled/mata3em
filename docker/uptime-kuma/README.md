# Uptime Kuma monitors

Configure these monitors in [Uptime Kuma](https://uptime.kuma.pet):

1. **HTTP(s)** — `https://moviyum.com`
   - Name: MoviYum Central
   - Interval: 60s
   - Expected status: 200

2. **HTTP(s)** — `https://moviyum.com/api/v1`
   - Name: MoviYum API
   - Expected keyword: `MoviYum API`

3. **HTTP(s)** — `https://moviyum.com/sitemap.xml`
   - Name: Sitemap
   - Interval: 300s

4. **TCP** — `{SERVER_IP}:3306`
   - Name: MySQL
   - Interval: 30s

5. **TCP** — `{SERVER_IP}:6379`
   - Name: Redis
   - Interval: 30s

**Alert channels:** Telegram or Email (configure in Uptime Kuma settings).
