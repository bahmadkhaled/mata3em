import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';

class SecureStorage {
  SecureStorage(this._secure, this._prefs);

  final FlutterSecureStorage _secure;
  final SharedPreferences _prefs;

  static const _tokenKey = 'auth_token';
  static const _tenantSlugKey = 'tenant_slug';
  static const _userKey = 'auth_user';

  Future<void> saveToken(String token) =>
      _secure.write(key: _tokenKey, value: token);

  Future<String?> getToken() => _secure.read(key: _tokenKey);

  Future<void> deleteToken() => _secure.delete(key: _tokenKey);

  Future<void> saveTenantSlug(String slug) =>
      _secure.write(key: _tenantSlugKey, value: slug);

  Future<String?> getTenantSlug() => _secure.read(key: _tenantSlugKey);

  Future<void> saveUser(Map<String, dynamic> user) =>
      _secure.write(key: _userKey, value: jsonEncode(user));

  Future<Map<String, dynamic>?> getUser() async {
    final raw = await _secure.read(key: _userKey);
    if (raw == null || raw.isEmpty) return null;
    return jsonDecode(raw) as Map<String, dynamic>;
  }

  Future<void> clearAll() async {
    await _secure.deleteAll();
  }

  Future<void> saveTenantDisplay({
    required String name,
    required String brandColor,
    String? logoUrl,
  }) async {
    await _prefs.setString('tenant_name', name);
    await _prefs.setString('brand_color', brandColor);
    await _prefs.setString('tenant_logo', logoUrl ?? '');
  }

  String? getTenantName() => _prefs.getString('tenant_name');

  String getBrandColor() => _prefs.getString('brand_color') ?? '#f97316';

  String? getTenantLogo() {
    final logo = _prefs.getString('tenant_logo');
    return logo != null && logo.isNotEmpty ? logo : null;
  }

  Future<void> saveCustomerTenant(String slug) =>
      _prefs.setString('customer_tenant', slug.trim().toLowerCase());

  String? getCustomerTenant() => _prefs.getString('customer_tenant');

  Future<void> saveCustomerLocale(String locale) =>
      _prefs.setString('customer_locale', locale);

  String getCustomerLocale() => _prefs.getString('customer_locale') ?? 'en';

  // Non-sensitive preferences
  Future<void> saveLocale(String locale) =>
      _prefs.setString('locale', locale);

  String? getLocale() => _prefs.getString('locale');

  Future<void> saveThemeMode(String mode) =>
      _prefs.setString('theme_mode', mode);

  String? getThemeMode() => _prefs.getString('theme_mode');
}
