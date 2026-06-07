# Uptime Kuma monitors

Configure these monitors in [Uptime Kuma](https://uptime.kuma.pet):

1. **HTTP(s)** — `https://Mata3em.com`
   - Name: Mata3em Central
   - Interval: 60s
   - Expected status: 200

2. **HTTP(s)** — `https://Mata3em.com/api/v1`
   - Name: Mata3em API
   - Expected keyword: `Mata3em API`

3. **HTTP(s)** — `https://Mata3em.com/sitemap.xml`
   - Name: Sitemap
   - Interval: 300s

4. **TCP** — `{SERVER_IP}:3306`
   - Name: MySQL
   - Interval: 30s

5. **TCP** — `{SERVER_IP}:6379`
   - Name: Redis
   - Interval: 30s

**Alert channels:** Telegram or Email (configure in Uptime Kuma settings).
