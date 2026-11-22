import 'package:material_ui/material_ui.dart';

import '../../services/api_service.dart';

// Warna khusus halaman transaksi agar konsisten dengan identitas aplikasi.

const Color _berry = Color(0xFF783B54);

const Color _dustyRose = Color(0xFFA94F70);

const Color _ivory = Color(0xFFFFF8F6);

const Color _muted = Color(0xFF947B84);

const Color _border = Color(0xFFEAD9DF);

class CustomerCartScreen extends StatefulWidget {
  final List<Map<String, dynamic>> initialItems;

  final ApiService apiService;

  final ValueChanged<List<Map<String, dynamic>>> onCartChanged;

  final VoidCallback onOrderCompleted;

  // Mode embedded mempertahankan navbar utama saat keranjang menjadi salah satu tab.
  final bool embedded;
  final VoidCallback? onEmptyBack;

  const CustomerCartScreen({
    super.key,

    required this.initialItems,

    required this.apiService,

    required this.onCartChanged,

    required this.onOrderCompleted,

    this.embedded = false,

    this.onEmptyBack,
  });

  @override
  State<CustomerCartScreen> createState() => _CustomerCartScreenState();
}

class _CustomerCartScreenState extends State<CustomerCartScreen> {
  late List<Map<String, dynamic>> _items;

  int _selectedTable = 1;

  String _paymentMethod = 'tunai';

  bool _isSubmitting = false;

  String _errorMessage = '';

  @override
  void initState() {
    super.initState();

    // Salin data awal supaya perubahan jumlah tidak mengubah data katalog.

    _items = widget.initialItems
        .map((item) => Map<String, dynamic>.from(item))
        .toList();
  }

  @override
  void didUpdateWidget(covariant CustomerCartScreen oldWidget) {
    super.didUpdateWidget(oldWidget);

    // Sinkronkan isi lokal saat tab utama memperbarui data keranjang.
    if (oldWidget.initialItems != widget.initialItems) {
      _items = widget.initialItems
          .map((item) => Map<String, dynamic>.from(item))
          .toList();
    }
  }

  int _itemId(Map<String, dynamic> item) {
    return int.tryParse('${item['id']}') ?? 0;
  }

  int _quantity(Map<String, dynamic> item) {
    return int.tryParse('${item['quantity']}') ?? 1;
  }

  double _price(Map<String, dynamic> item) {
    final value = item['selling_price'];

    if (value is num) return value.toDouble();

    return double.tryParse('$value') ?? 0;
  }

  // Hitung subtotal dari harga menu dan jumlah yang dipilih.

  double get _subtotal {
    return _items.fold<double>(
      0,

      (total, item) => total + (_price(item) * _quantity(item)),
    );
  }

  // Samakan pembulatan dua angka desimal dengan perhitungan backend.

  double _roundTwoDecimals(double value) {
    return (value * 100).roundToDouble() / 100;
  }

  double get _serviceCharge => _roundTwoDecimals(_subtotal * 0.05);

  double get _tax => _roundTwoDecimals((_subtotal + _serviceCharge) * 0.10);

  double get _estimatedTotal => _subtotal + _serviceCharge + _tax;

  // Format nominal dalam Rupiah tanpa mengubah nilai aslinya.

  String _formatRupiah(num value) {
    final formatted = value.round().toString().replaceAllMapped(
      RegExp(r'\B(?=(\d{3})+(?!\d))'),

      (match) => '.',
    );

    return 'Rp $formatted';
  }

  // Beri tahu halaman katalog setiap kali isi keranjang berubah.

  void _notifyCartChanged() {
    final updatedItems = _items
        .map((item) => Map<String, dynamic>.from(item))
        .toList();

    widget.onCartChanged(updatedItems);
  }

  void _changeQuantity(int id, int change) {
    final index = _items.indexWhere((item) => _itemId(item) == id);

    if (index == -1) return;

    final currentQuantity = _quantity(_items[index]);

    final newQuantity = currentQuantity + change;

    // Jumlah harus minimal satu dan maksimal 999 sesuai batas API.

    if (newQuantity < 1 || newQuantity > 999) return;

    setState(() {
      _items[index]['quantity'] = newQuantity;

      _errorMessage = '';
    });

    _notifyCartChanged();
  }

  void _removeItem(int id) {
    setState(() {
      _items.removeWhere((item) => _itemId(item) == id);

      _errorMessage = '';
    });

    _notifyCartChanged();
  }

  // Ambil pesan validasi pertama dari Laravel jika pesanan ditolak.

  String _readApiError(ApiException exception) {
    for (final messages in exception.errors.values) {
      if (messages.isNotEmpty) return messages.first;
    }

    return exception.message;
  }

  // Kirim pesanan ke Laravel. Backend tetap memeriksa stok secara aktual.

  Future<void> _submitOrder() async {
    if (_items.isEmpty || _isSubmitting) return;

    setState(() {
      _isSubmitting = true;

      _errorMessage = '';
    });

    try {
      final order = await widget.apiService.createOrder(
        tableNumber: _selectedTable,

        paymentMethod: _paymentMethod,

        items: _items.map((item) {
          return {'menu_id': _itemId(item), 'quantity': _quantity(item)};
        }).toList(),
      );

      if (!mounted) return;

      final orderNumber = order['order_number']?.toString() ?? '-';

      final total = order['total'] is num
          ? (order['total'] as num).toDouble()
          : double.tryParse('${order['total']}') ?? _estimatedTotal;

      await showDialog<void>(
        context: context,

        barrierDismissible: false,

        builder: (dialogContext) {
          return AlertDialog(
            backgroundColor: Colors.white,

            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(18),
            ),

            icon: const Icon(
              Icons.check_circle_outline,

              color: _dustyRose,

              size: 48,
            ),

            title: const Text(
              'Pesanan berhasil dibuat',

              textAlign: TextAlign.center,

              style: TextStyle(
                color: _berry,

                fontWeight: FontWeight.bold,

                fontSize: 18,
              ),
            ),

            content: Column(
              mainAxisSize: MainAxisSize.min,

              children: [
                Text(
                  orderNumber,

                  style: const TextStyle(
                    color: _dustyRose,

                    fontWeight: FontWeight.bold,

                    fontSize: 20,
                  ),
                ),

                const SizedBox(height: 12),

                _receiptRow('Nomor meja', 'Meja $_selectedTable'),

                _receiptRow(
                  'Pembayaran',

                  _paymentMethod == 'tunai' ? 'Tunai' : 'QRIS',
                ),

                _receiptRow('Status', 'Baru'),

                const Divider(height: 22),

                _receiptRow(
                  'Total pesanan',

                  _formatRupiah(total),

                  isBold: true,
                ),

                const SizedBox(height: 8),

                const Text(
                  'Pesananmu sudah tercatat. Silakan pantau status pesanan melalui aplikasi.',

                  textAlign: TextAlign.center,

                  style: TextStyle(color: _muted, fontSize: 11, height: 1.5),
                ),
              ],
            ),

            actions: [
              SizedBox(
                width: double.infinity,

                child: FilledButton(
                  style: FilledButton.styleFrom(
                    backgroundColor: _berry,

                    foregroundColor: Colors.white,
                  ),

                  onPressed: () => Navigator.pop(dialogContext),

                  child: const Text('Kembali ke menu'),
                ),
              ),
            ],
          );
        },
      );

      if (!mounted) return;

      // Jalankan callback setelah dialog ditutup agar konteks keranjang tetap aktif.
      widget.onOrderCompleted();

      if (!mounted) return;

      // Dalam mode tab, perpindahan halaman ditangani navbar utama.
      if (!widget.embedded) {
        Navigator.of(context).pop();
      }
    } on ApiException catch (e) {
      if (!mounted) return;

      setState(() {
        _errorMessage = _readApiError(e);
      });
    } catch (_) {
      if (!mounted) return;

      setState(() {
        _errorMessage = 'Pesanan gagal dikirim. Silakan coba kembali.';
      });
    } finally {
      if (mounted) {
        setState(() => _isSubmitting = false);
      }
    }
  }

  Widget _receiptRow(String label, String value, {bool isBold = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),

      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,

        children: [
          Text(label, style: const TextStyle(color: _muted, fontSize: 12)),

          Text(
            value,

            style: TextStyle(
              color: _berry,

              fontSize: 12,

              fontWeight: isBold ? FontWeight.bold : FontWeight.w600,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCartItem(Map<String, dynamic> item) {
    final id = _itemId(item);

    final quantity = _quantity(item);

    final name = item['name']?.toString() ?? 'Menu';

    final category = item['category']?.toString() ?? 'Lainnya';

    final price = _price(item);

    return Container(
      margin: const EdgeInsets.only(bottom: 12),

      padding: const EdgeInsets.all(14),

      decoration: BoxDecoration(
        color: Colors.white,

        borderRadius: BorderRadius.circular(14),

        border: Border.all(color: _border),
      ),

      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,

        children: [
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,

            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,

                  children: [
                    Text(
                      name,

                      style: const TextStyle(
                        color: _berry,

                        fontWeight: FontWeight.bold,

                        fontSize: 14,
                      ),
                    ),

                    const SizedBox(height: 4),

                    Text(
                      category,

                      style: const TextStyle(color: _muted, fontSize: 11),
                    ),

                    const SizedBox(height: 7),

                    Text(
                      _formatRupiah(price),

                      style: const TextStyle(
                        color: _dustyRose,

                        fontWeight: FontWeight.w600,

                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              ),

              IconButton(
                tooltip: 'Hapus menu',

                onPressed: _isSubmitting ? null : () => _removeItem(id),

                icon: const Icon(Icons.delete_outline, color: Colors.redAccent),
              ),
            ],
          ),

          const Divider(height: 20),

          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,

            children: [
              const Text(
                'Jumlah',

                style: TextStyle(color: _muted, fontSize: 12),
              ),

              Row(
                children: [
                  IconButton(
                    visualDensity: VisualDensity.compact,

                    onPressed: _isSubmitting || quantity <= 1
                        ? null
                        : () => _changeQuantity(id, -1),

                    icon: const Icon(Icons.remove_circle_outline),

                    color: _berry,
                  ),

                  SizedBox(
                    width: 30,

                    child: Text(
                      '$quantity',

                      textAlign: TextAlign.center,

                      style: const TextStyle(
                        color: _berry,

                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),

                  IconButton(
                    visualDensity: VisualDensity.compact,

                    onPressed: _isSubmitting || quantity >= 999
                        ? null
                        : () => _changeQuantity(id, 1),

                    icon: const Icon(Icons.add_circle_outline),

                    color: _berry,
                  ),
                ],
              ),

              Text(
                _formatRupiah(price * quantity),

                style: const TextStyle(
                  color: _berry,

                  fontWeight: FontWeight.bold,

                  fontSize: 12,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildOrderSummary() {
    return Container(
      padding: const EdgeInsets.all(16),

      decoration: BoxDecoration(
        color: Colors.white,

        borderRadius: BorderRadius.circular(14),

        border: Border.all(color: _border),
      ),

      child: Column(
        children: [
          _receiptRow('Subtotal', _formatRupiah(_subtotal)),

          _receiptRow('Biaya layanan (5%)', _formatRupiah(_serviceCharge)),

          _receiptRow('Pajak (10%)', _formatRupiah(_tax)),

          const Divider(height: 22),

          _receiptRow(
            'Estimasi total',

            _formatRupiah(_estimatedTotal),

            isBold: true,
          ),

          const SizedBox(height: 7),

          const Text(
            'Total akhir mengikuti perhitungan server saat pesanan dibuat.',

            style: TextStyle(color: _muted, fontSize: 10, height: 1.4),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _ivory,

      appBar: AppBar(
        backgroundColor: _ivory,

        foregroundColor: _berry,

        elevation: 0,

        title: const Text(
          'Keranjang',

          style: TextStyle(fontWeight: FontWeight.bold),
        ),
      ),

      body: _items.isEmpty
          ? Center(
              child: Padding(
                padding: const EdgeInsets.all(28),

                child: Column(
                  mainAxisSize: MainAxisSize.min,

                  children: [
                    const Icon(
                      Icons.shopping_basket_outlined,

                      size: 55,

                      color: _dustyRose,
                    ),

                    const SizedBox(height: 14),

                    const Text(
                      'Keranjang masih kosong',

                      style: TextStyle(
                        color: _berry,

                        fontSize: 17,

                        fontWeight: FontWeight.bold,
                      ),
                    ),

                    const SizedBox(height: 7),

                    const Text(
                      'Pilih menu yang tersedia untuk mulai memesan.',

                      textAlign: TextAlign.center,

                      style: TextStyle(color: _muted, fontSize: 12),
                    ),

                    const SizedBox(height: 18),

                    FilledButton(
                      style: FilledButton.styleFrom(
                        backgroundColor: _berry,

                        foregroundColor: Colors.white,
                      ),

                      onPressed: widget.embedded
                          ? (widget.onEmptyBack ?? () {})
                          : () => Navigator.pop(context),

                      child: const Text('Kembali ke menu'),
                    ),
                  ],
                ),
              ),
            )
          : ListView(
              padding: const EdgeInsets.fromLTRB(20, 12, 20, 30),

              children: [
                const Text(
                  'Menu pilihanmu',

                  style: TextStyle(
                    color: _berry,

                    fontSize: 19,

                    fontWeight: FontWeight.bold,
                  ),
                ),

                const SizedBox(height: 5),

                Text(
                  '${_items.length} jenis menu dalam keranjang',

                  style: const TextStyle(color: _muted, fontSize: 11),
                ),

                const SizedBox(height: 16),

                ..._items.map(_buildCartItem),

                const SizedBox(height: 10),

                const Text(
                  'Ringkasan pembayaran',

                  style: TextStyle(
                    color: _berry,

                    fontSize: 16,

                    fontWeight: FontWeight.bold,
                  ),
                ),

                const SizedBox(height: 12),

                _buildOrderSummary(),

                const SizedBox(height: 24),

                const Text(
                  'Pengaturan pesanan',

                  style: TextStyle(
                    color: _berry,

                    fontSize: 16,

                    fontWeight: FontWeight.bold,
                  ),
                ),

                const SizedBox(height: 12),

                // Pilihan meja dibatasi sesuai ketentuan bisnis 1 sampai 10.
                DropdownButtonFormField<int>(
                  initialValue: _selectedTable,

                  decoration: InputDecoration(
                    labelText: 'Nomor meja',

                    prefixIcon: const Icon(
                      Icons.table_restaurant_outlined,

                      color: _dustyRose,
                    ),

                    filled: true,

                    fillColor: Colors.white,

                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),

                  items: List.generate(10, (index) {
                    final table = index + 1;

                    return DropdownMenuItem(
                      value: table,

                      child: Text('Meja $table'),
                    );
                  }),

                  onChanged: _isSubmitting
                      ? null
                      : (value) {
                          if (value != null) {
                            setState(() => _selectedTable = value);
                          }
                        },
                ),

                const SizedBox(height: 16),

                // Tunai dan QRIS dicatat sebagai metode pembayaran pesanan.
                DropdownButtonFormField<String>(
                  initialValue: _paymentMethod,

                  decoration: InputDecoration(
                    labelText: 'Metode pembayaran',

                    prefixIcon: const Icon(
                      Icons.payment_outlined,

                      color: _dustyRose,
                    ),

                    filled: true,

                    fillColor: Colors.white,

                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),

                  items: const [
                    DropdownMenuItem(value: 'tunai', child: Text('Tunai')),

                    DropdownMenuItem(value: 'qris', child: Text('QRIS')),
                  ],

                  onChanged: _isSubmitting
                      ? null
                      : (value) {
                          if (value != null) {
                            setState(() => _paymentMethod = value);
                          }
                        },
                ),

                const SizedBox(height: 8),

                const Text(
                  'Metode pembayaran akan dicatat pada pesanan. '
                  'Transaksi pembayaran tidak diproses melalui aplikasi ini.',

                  style: TextStyle(color: _muted, fontSize: 10, height: 1.5),
                ),

                if (_errorMessage.isNotEmpty) ...[
                  const SizedBox(height: 18),

                  Container(
                    padding: const EdgeInsets.all(12),

                    decoration: BoxDecoration(
                      color: const Color(0xFFFFEEEE),

                      borderRadius: BorderRadius.circular(10),

                      border: Border.all(color: const Color(0xFFFFCDD2)),
                    ),

                    child: Row(
                      crossAxisAlignment: CrossAxisAlignment.start,

                      children: [
                        const Icon(
                          Icons.error_outline,

                          color: Colors.redAccent,

                          size: 18,
                        ),

                        const SizedBox(width: 8),

                        Expanded(
                          child: Text(
                            _errorMessage,

                            style: const TextStyle(
                              color: Color(0xFFB3261E),

                              fontSize: 12,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],

                const SizedBox(height: 22),

                SizedBox(
                  height: 52,

                  child: FilledButton(
                    style: FilledButton.styleFrom(
                      backgroundColor: _berry,

                      foregroundColor: Colors.white,

                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),

                    onPressed: _isSubmitting || _items.isEmpty
                        ? null
                        : _submitOrder,

                    child: _isSubmitting
                        ? const SizedBox(
                            height: 21,

                            width: 21,

                            child: CircularProgressIndicator(
                              color: Colors.white,

                              strokeWidth: 2,
                            ),
                          )
                        : const Text(
                            'Buat pesanan',

                            style: TextStyle(
                              fontWeight: FontWeight.bold,

                              fontSize: 14,
                            ),
                          ),
                  ),
                ),
              ],
            ),
    );
  }
}
