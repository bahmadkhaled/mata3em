import 'package:flutter/material.dart';

import '../../core/models/branch.dart';

class BranchFormScreen extends StatefulWidget {
  const BranchFormScreen({
    super.key,
    this.branch,
    required this.onSave,
  });

  final Branch? branch;
  final Future<void> Function(Map<String, dynamic> data) onSave;

  @override
  State<BranchFormScreen> createState() => _BranchFormScreenState();
}

class _BranchFormScreenState extends State<BranchFormScreen> {
  final _name = TextEditingController();
  final _phone = TextEditingController();
  final _whatsapp = TextEditingController();
  final _address = TextEditingController();
  final _mapsUrl = TextEditingController();
  final Map<String, Map<String, String?>> _hours = {};
  bool _saving = false;

  static const _days = [
    'monday',
    'tuesday',
    'wednesday',
    'thursday',
    'friday',
    'saturday',
    'sunday',
  ];

  @override
  void initState() {
    super.initState();
    final b = widget.branch;
    if (b != null) {
      _name.text = b.name;
      _phone.text = b.phone ?? '';
      _whatsapp.text = b.whatsapp ?? '';
      _address.text = b.address ?? '';
      _mapsUrl.text = b.mapsUrl ?? '';
    }
    for (final day in _days) {
      _hours[day] = {'open': '09:00', 'close': '22:00', 'closed': 'false'};
    }
  }

  @override
  void dispose() {
    _name.dispose();
    _phone.dispose();
    _whatsapp.dispose();
    _address.dispose();
    _mapsUrl.dispose();
    super.dispose();
  }

  Future<void> _pickTime(String day, bool isOpen) async {
    final picked = await showTimePicker(
      context: context,
      initialTime: const TimeOfDay(hour: 9, minute: 0),
    );
    if (picked == null) return;
    final formatted =
        '${picked.hour.toString().padLeft(2, '0')}:${picked.minute.toString().padLeft(2, '0')}';
    setState(() {
      _hours[day]![isOpen ? 'open' : 'close'] = formatted;
    });
  }

  Future<void> _save() async {
    setState(() => _saving = true);
    await widget.onSave({
      'name': {'en': _name.text.trim()},
      'phone': _phone.text.trim(),
      'whatsapp': _whatsapp.text.trim(),
      'address': {'en': _address.text.trim()},
      'maps_url': _mapsUrl.text.trim(),
      'opening_hours': _hours,
    });
    if (mounted) Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.branch == null ? 'Add branch' : 'Edit branch'),
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          TextField(
            controller: _name,
            decoration: const InputDecoration(labelText: 'Name'),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _phone,
            decoration: const InputDecoration(labelText: 'Phone'),
            keyboardType: TextInputType.phone,
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _whatsapp,
            decoration: const InputDecoration(labelText: 'WhatsApp'),
            keyboardType: TextInputType.phone,
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _address,
            decoration: const InputDecoration(labelText: 'Address'),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _mapsUrl,
            decoration: const InputDecoration(labelText: 'Google Maps URL'),
          ),
          const SizedBox(height: 24),
          const Text('Opening hours', style: TextStyle(fontWeight: FontWeight.bold)),
          ..._days.map((day) {
            final closed = _hours[day]!['closed'] == 'true';
            return Card(
              child: Padding(
                padding: const EdgeInsets.all(8),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Expanded(
                          child: Text(
                            day[0].toUpperCase() + day.substring(1),
                            style: const TextStyle(fontWeight: FontWeight.w600),
                          ),
                        ),
                        Switch(
                          value: !closed,
                          onChanged: (open) {
                            setState(() {
                              _hours[day]!['closed'] = open ? 'false' : 'true';
                            });
                          },
                        ),
                      ],
                    ),
                    if (!closed)
                      Row(
                        children: [
                          TextButton(
                            onPressed: () => _pickTime(day, true),
                            child: Text('Open: ${_hours[day]!['open']}'),
                          ),
                          TextButton(
                            onPressed: () => _pickTime(day, false),
                            child: Text('Close: ${_hours[day]!['close']}'),
                          ),
                        ],
                      ),
                  ],
                ),
              ),
            );
          }),
          const SizedBox(height: 24),
          ElevatedButton(
            onPressed: _saving ? null : _save,
            child: _saving
                ? const SizedBox(
                    height: 22,
                    width: 22,
                    child: CircularProgressIndicator(strokeWidth: 2),
                  )
                : const Text('Save'),
          ),
        ],
      ),
    );
  }
}
