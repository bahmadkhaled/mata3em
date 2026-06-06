class QrUrlParser {
  QrUrlParser._();

  static bool isMoviyumMenuUrl(String url) => url.contains('/m/');

  static String? extractToken(String url) {
    if (!isMoviyumMenuUrl(url)) return null;
    final parts = url.split('/m/');
    if (parts.length < 2) return null;
    final token = parts.last.split('?').first.split('#').first;
    return token.isEmpty ? null : token;
  }

  static String? extractTenantSlug(String url) {
    try {
      final uri = Uri.parse(url);
      final host = uri.host;
      if (host == 'localhost' ||
          host == '127.0.0.1' ||
          host.startsWith('10.0.2.2')) {
        return uri.queryParameters['tenant'];
      }
      final parts = host.split('.');
      if (parts.length >= 3 && parts.last == 'com') {
        return parts.first;
      }
      if (parts.length >= 2) {
        return parts.first;
      }
    } catch (_) {}
    return null;
  }
}
