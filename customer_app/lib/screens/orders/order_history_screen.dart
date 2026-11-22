import 'package:material_ui/material_ui.dart';

import '../../services/api_service.dart';

// Warna halaman riwayat mengikuti identitas Kedai Kopi Senja.

const Color _berry = Color(0xFF783B54);

const Color _dustyRose = Color(0xFFA94F70);

const Color _ivory = Color(0xFFFFF8F6);

const Color _muted = Color(0xFF947B84);

const Color _border = Color(0xFFEAD9DF);

class CustomerOrderHistoryScreen extends StatefulWidget {

  final ApiService apiService;

  const CustomerOrderHistoryScreen({super.key, required this.apiService});

  @override

  State<CustomerOrderHistoryScreen> createState() =>

      _CustomerOrderHistoryScreenState();

}

class _CustomerOrderHistoryScreenState

    extends State<CustomerOrderHistoryScreen> {

  List<Map<String, dynamic>> _orders = [];

  bool _isLoading = true;

  String? _errorMessage;

  @override

  void initState() {

    super.initState();

    _loadOrders();

  }

  // Mengambil riwayat pesanan milik akun pelanggan yang sedang login.

  Future<void> _loadOrders() async {

    setState(() {

      _isLoading = true;

      _errorMessage = null;

    });

    try {

      final orders = await widget.apiService.getOrders();

      if (!mounted) return;

      setState(() {

        _orders = orders;

        _isLoading = false;

      });

    } on ApiException catch (e) {

      if (!mounted) return;

      setState(() {

        _errorMessage = e.message;

        _isLoading = false;

      });

    } catch (_) {

      if (!mounted) return;

      setState(() {

        _errorMessage = 'Riwayat pesanan gagal dimuat. Coba kembali.';

        _isLoading = false;

      });

    }

  }

  // Mengubah nilai angka dari API menjadi format Rupiah.

  String _formatRupiah(dynamic value) {

    final amount = value is num ? value.round() : int.tryParse('$value') ?? 0;

    final formatted = amount.toString().replaceAllMapped(

      RegExp(r'\B(?=(\d{3})+(?!\d))'),

      (match) => '.',

    );

    return 'Rp $formatted';

  }

  // Membaca tanggal ISO dari Laravel dan menampilkannya dalam waktu lokal.

  String _formatDate(dynamic value) {

    if (value == null) return '-';

    final date = DateTime.tryParse(value.toString())?.toLocal();

    if (date == null) return '-';

    String twoDigits(int number) => number.toString().padLeft(2, '0');

    return '${twoDigits(date.day)}/'

        '${twoDigits(date.month)}/'

        '${date.year} '

        '${twoDigits(date.hour)}:'

        '${twoDigits(date.minute)}';

  }

  String _statusLabel(String status) {

    switch (status.toLowerCase()) {

      case 'baru':

        return 'Baru';

      case 'diproses':

        return 'Diproses';

      case 'selesai':

        return 'Selesai';

      case 'dibatalkan':

        return 'Dibatalkan';

      default:

        // Status lain tetap ditampilkan sesuai nilai yang dikirim server.

        return status.isEmpty ? '-' : status;

    }

  }

  Color _statusColor(String status) {

    switch (status.toLowerCase()) {

      case 'baru':

        return Colors.orange.shade800;

      case 'diproses':

        return Colors.blue.shade700;

      case 'selesai':

        return Colors.green.shade700;

      case 'dibatalkan':

        return Colors.red.shade700;

      default:

        return _muted;

    }

  }

  String _paymentLabel(dynamic value) {

    switch (value.toString().toLowerCase()) {

      case 'tunai':

        return 'Tunai';

      case 'qris':

        return 'QRIS';

      default:

        return value?.toString() ?? '-';

    }

  }

  // Membuka detail dan mengambil ulang status terbaru saat layar dibuka.

  Future<void> _openOrderDetail(int orderId) async {

    await Navigator.of(context).push<void>(

      MaterialPageRoute(

        builder: (_) => CustomerOrderDetailScreen(

          orderId: orderId,

          apiService: widget.apiService,

        ),

      ),

    );

    // Perbarui riwayat setelah pelanggan kembali dari detail pesanan.

    if (mounted) {

      _loadOrders();

    }

  }

  Widget _buildEmptyState() {

    return Center(

      child: Padding(

        padding: const EdgeInsets.all(28),

        child: Column(

          mainAxisSize: MainAxisSize.min,

          children: [

            const Icon(

              Icons.receipt_long_outlined,

              size: 58,

              color: _dustyRose,

            ),

            const SizedBox(height: 15),

            const Text(

              'Belum ada pesanan',

              style: TextStyle(

                color: _berry,

                fontSize: 17,

                fontWeight: FontWeight.bold,

              ),

            ),

            const SizedBox(height: 7),

            const Text(

              'Pesanan yang berhasil dibuat akan tampil di sini.',

              textAlign: TextAlign.center,

              style: TextStyle(color: _muted, fontSize: 12, height: 1.5),

            ),

            const SizedBox(height: 16),

            OutlinedButton.icon(

              onPressed: _loadOrders,

              icon: const Icon(Icons.refresh),

              label: const Text('Muat ulang'),

            ),

          ],

        ),

      ),

    );

  }

  Widget _buildOrderCard(Map<String, dynamic> order) {

    final id = int.tryParse('${order['id']}') ?? 0;

    final orderNumber = order['order_number']?.toString() ?? '#$id';

    final status = order['status']?.toString() ?? '';

    final tableNumber = order['table_number']?.toString() ?? '-';

    return Container(

      margin: const EdgeInsets.only(bottom: 13),

      decoration: BoxDecoration(

        color: Colors.white,

        borderRadius: BorderRadius.circular(15),

        border: Border.all(color: _border),

      ),

      child: InkWell(

        borderRadius: BorderRadius.circular(15),

        onTap: id == 0 ? null : () => _openOrderDetail(id),

        child: Padding(

          padding: const EdgeInsets.all(15),

          child: Column(

            crossAxisAlignment: CrossAxisAlignment.start,

            children: [

              Row(

                children: [

                  const Icon(

                    Icons.receipt_outlined,

                    color: _dustyRose,

                    size: 20,

                  ),

                  const SizedBox(width: 8),

                  Expanded(

                    child: Text(

                      orderNumber,

                      style: const TextStyle(

                        color: _berry,

                        fontSize: 14,

                        fontWeight: FontWeight.bold,

                      ),

                    ),

                  ),

                  _OrderStatusBadge(

                    label: _statusLabel(status),

                    color: _statusColor(status),

                  ),

                ],

              ),

              const SizedBox(height: 12),

              Text(

                _formatDate(order['order_date']),

                style: const TextStyle(color: _muted, fontSize: 11),

              ),

              const SizedBox(height: 9),

              Row(

                children: [

                  const Icon(

                    Icons.table_restaurant_outlined,

                    color: _muted,

                    size: 16,

                  ),

                  const SizedBox(width: 6),

                  Text(

                    'Meja $tableNumber',

                    style: const TextStyle(color: _muted, fontSize: 11),

                  ),

                  const SizedBox(width: 15),

                  const Icon(Icons.payment_outlined, color: _muted, size: 16),

                  const SizedBox(width: 6),

                  Text(

                    _paymentLabel(order['payment_method']),

                    style: const TextStyle(color: _muted, fontSize: 11),

                  ),

                ],

              ),

              const Divider(height: 24),

              Row(

                mainAxisAlignment: MainAxisAlignment.spaceBetween,

                children: [

                  const Text(

                    'Total pesanan',

                    style: TextStyle(color: _muted, fontSize: 12),

                  ),

                  Text(

                    _formatRupiah(order['total']),

                    style: const TextStyle(

                      color: _berry,

                      fontSize: 14,

                      fontWeight: FontWeight.bold,

                    ),

                  ),

                ],

              ),

              const SizedBox(height: 9),

              const Row(

                mainAxisAlignment: MainAxisAlignment.end,

                children: [

                  Text(

                    'Lihat detail dan struk',

                    style: TextStyle(

                      color: _dustyRose,

                      fontSize: 11,

                      fontWeight: FontWeight.w600,

                    ),

                  ),

                  SizedBox(width: 4),

                  Icon(Icons.arrow_forward_ios, color: _dustyRose, size: 11),

                ],

              ),

            ],

          ),

        ),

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

          'Riwayat pesanan',

          style: TextStyle(fontWeight: FontWeight.bold),

        ),

        actions: [

          IconButton(

            tooltip: 'Muat ulang',

            onPressed: _isLoading ? null : _loadOrders,

            icon: const Icon(Icons.refresh),

          ),

        ],

      ),

      body: RefreshIndicator(

        color: _berry,

        onRefresh: _loadOrders,

        child: _isLoading && _orders.isEmpty

            ? ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                children: const [

                  SizedBox(height: 180),

                  Center(

                    child: CircularProgressIndicator(

                      color: _berry,

                      strokeWidth: 2,

                    ),

                  ),

                  SizedBox(height: 15),

                  Center(

                    child: Text(

                      'Memuat riwayat pesanan...',

                      style: TextStyle(color: _muted, fontSize: 12),

                    ),

                  ),

                ],

              )

            : _errorMessage != null && _orders.isEmpty

            ? ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                padding: const EdgeInsets.all(22),

                children: [

                  const SizedBox(height: 100),

                  const Icon(

                    Icons.wifi_off_outlined,

                    color: _dustyRose,

                    size: 45,

                  ),

                  const SizedBox(height: 12),

                  Text(

                    _errorMessage!,

                    textAlign: TextAlign.center,

                    style: const TextStyle(color: _muted, fontSize: 12),

                  ),

                  const SizedBox(height: 15),

                  Center(

                    child: OutlinedButton.icon(

                      onPressed: _loadOrders,

                      icon: const Icon(Icons.refresh),

                      label: const Text('Coba lagi'),

                    ),

                  ),

                ],

              )

            : _orders.isEmpty

            ? ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                children: [

                  SizedBox(

                    height: MediaQuery.sizeOf(context).height * 0.55,

                    child: _buildEmptyState(),

                  ),

                ],

              )

            : ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                padding: const EdgeInsets.fromLTRB(20, 16, 20, 28),

                children: [

                  const Text(

                    'Pesanan kamu',

                    style: TextStyle(

                      color: _berry,

                      fontSize: 19,

                      fontWeight: FontWeight.bold,

                    ),

                  ),

                  const SizedBox(height: 5),

                  Text(

                    '${_orders.length} pesanan ditampilkan',

                    style: const TextStyle(color: _muted, fontSize: 11),

                  ),

                  const SizedBox(height: 17),

                  if (_errorMessage != null) ...[

                    Text(

                      _errorMessage!,

                      style: const TextStyle(

                        color: Colors.redAccent,

                        fontSize: 11,

                      ),

                    ),

                    const SizedBox(height: 10),

                  ],

                  ..._orders.map(_buildOrderCard),

                  const SizedBox(height: 8),

                  const Text(

                    'Tarik layar ke bawah untuk memperbarui status pesanan.',

                    textAlign: TextAlign.center,

                    style: TextStyle(color: _muted, fontSize: 10),

                  ),

                ],

              ),

      ),

    );

  }

}

// Lencana status agar status pesanan mudah dibedakan.

class _OrderStatusBadge extends StatelessWidget {

  final String label;

  final Color color;

  const _OrderStatusBadge({required this.label, required this.color});

  @override

  Widget build(BuildContext context) {

    return Container(

      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 6),

      decoration: BoxDecoration(

        color: color.withValues(alpha: 0.10),

        borderRadius: BorderRadius.circular(8),

      ),

      child: Text(

        label,

        style: TextStyle(

          color: color,

          fontSize: 10,

          fontWeight: FontWeight.bold,

        ),

      ),

    );

  }

}

// ============================================================

// DETAIL PESANAN DAN STRUK DIGITAL

// ============================================================

class CustomerOrderDetailScreen extends StatefulWidget {

  final int orderId;

  final ApiService apiService;

  const CustomerOrderDetailScreen({

    super.key,

    required this.orderId,

    required this.apiService,

  });

  @override

  State<CustomerOrderDetailScreen> createState() =>

      _CustomerOrderDetailScreenState();

}

class _CustomerOrderDetailScreenState extends State<CustomerOrderDetailScreen> {

  Map<String, dynamic>? _order;

  bool _isLoading = true;

  String? _errorMessage;

  @override

  void initState() {

    super.initState();

    _loadDetail();

  }

  // Meminta detail dari server agar status dan isi struk selalu terkini.

  Future<void> _loadDetail() async {

    setState(() {

      _isLoading = true;

      _errorMessage = null;

    });

    try {

      final order = await widget.apiService.getOrderDetail(widget.orderId);

      if (!mounted) return;

      setState(() {

        _order = order;

        _isLoading = false;

      });

    } on ApiException catch (e) {

      if (!mounted) return;

      setState(() {

        _errorMessage = e.message;

        _isLoading = false;

      });

    } catch (_) {

      if (!mounted) return;

      setState(() {

        _errorMessage = 'Detail pesanan gagal dimuat.';

        _isLoading = false;

      });

    }

  }

  String _formatRupiah(dynamic value) {

    final amount = value is num ? value.round() : int.tryParse('$value') ?? 0;

    final formatted = amount.toString().replaceAllMapped(

      RegExp(r'\B(?=(\d{3})+(?!\d))'),

      (match) => '.',

    );

    return 'Rp $formatted';

  }

  String _formatDate(dynamic value) {

    if (value == null) return '-';

    final date = DateTime.tryParse(value.toString())?.toLocal();

    if (date == null) return '-';

    String twoDigits(int number) => number.toString().padLeft(2, '0');

    return '${twoDigits(date.day)}/'

        '${twoDigits(date.month)}/'

        '${date.year} '

        '${twoDigits(date.hour)}:'

        '${twoDigits(date.minute)}';

  }

  String _statusLabel(String status) {

    switch (status.toLowerCase()) {

      case 'baru':

        return 'Baru';

      case 'diproses':

        return 'Diproses';

      case 'selesai':

        return 'Selesai';

      case 'dibatalkan':

        return 'Dibatalkan';

      default:

        return status.isEmpty ? '-' : status;

    }

  }

  String _paymentLabel(dynamic value) {

    switch (value.toString().toLowerCase()) {

      case 'tunai':

        return 'Tunai';

      case 'qris':

        return 'QRIS';

      default:

        return value?.toString() ?? '-';

    }

  }

  List<Map<String, dynamic>> _readItems(dynamic value) {

    if (value is! List) return [];

    return value

        .whereType<Map>()

        .map((item) => Map<String, dynamic>.from(item))

        .toList();

  }

  Widget _receiptRow(String label, String value, {bool isBold = false}) {

    return Padding(

      padding: const EdgeInsets.symmetric(vertical: 7),

      child: Row(

        crossAxisAlignment: CrossAxisAlignment.start,

        children: [

          Expanded(

            child: Text(

              label,

              style: TextStyle(

                color: isBold ? _berry : _muted,

                fontSize: isBold ? 13 : 12,

                fontWeight: isBold ? FontWeight.bold : FontWeight.normal,

              ),

            ),

          ),

          const SizedBox(width: 10),

          Text(

            value,

            textAlign: TextAlign.right,

            style: TextStyle(

              color: _berry,

              fontSize: isBold ? 13 : 12,

              fontWeight: isBold ? FontWeight.bold : FontWeight.w600,

            ),

          ),

        ],

      ),

    );

  }

  Widget _buildReceipt(Map<String, dynamic> order) {

    final orderNumber = order['order_number']?.toString() ?? '-';

    final status = order['status']?.toString() ?? '';

    final items = _readItems(order['items']);

    return Container(

      padding: const EdgeInsets.all(19),

      decoration: BoxDecoration(

        color: Colors.white,

        borderRadius: BorderRadius.circular(16),

        border: Border.all(color: _border),

      ),

      child: Column(

        crossAxisAlignment: CrossAxisAlignment.start,

        children: [

          const Center(

            child: Column(

              children: [

                Icon(Icons.local_cafe_outlined, size: 36, color: _dustyRose),

                SizedBox(height: 8),

                Text(

                  'KEDAI KOPI SENJA',

                  style: TextStyle(

                    color: _berry,

                    letterSpacing: 2,

                    fontWeight: FontWeight.bold,

                    fontSize: 13,

                  ),

                ),

                SizedBox(height: 4),

                Text(

                  'STRUK PEMESANAN',

                  style: TextStyle(

                    color: _muted,

                    fontSize: 10,

                    letterSpacing: 1,

                  ),

                ),

              ],

            ),

          ),

          const SizedBox(height: 18),

          const Divider(color: _border),

          _receiptRow('Nomor pesanan', orderNumber),

          _receiptRow('Tanggal', _formatDate(order['order_date'])),

          _receiptRow('Nomor meja', 'Meja ${order['table_number'] ?? '-'}'),

          _receiptRow('Pembayaran', _paymentLabel(order['payment_method'])),

          _receiptRow('Status', _statusLabel(status)),

          const Divider(color: _border, height: 25),

          const Text(

            'Rincian menu',

            style: TextStyle(

              color: _berry,

              fontSize: 13,

              fontWeight: FontWeight.bold,

            ),

          ),

          const SizedBox(height: 12),

          if (items.isEmpty)

            const Text(

              'Tidak ada rincian menu.',

              style: TextStyle(color: _muted, fontSize: 12),

            )

          else

            ...items.map((item) {

              final name = item['menu_name']?.toString() ?? 'Menu';

              final quantity = item['quantity'] ?? 0;

              final unitPrice = _formatRupiah(item['unit_price']);

              final subtotal = _formatRupiah(item['subtotal']);

              return Padding(

                padding: const EdgeInsets.only(bottom: 13),

                child: Column(

                  crossAxisAlignment: CrossAxisAlignment.start,

                  children: [

                    Text(

                      name,

                      style: const TextStyle(

                        color: _berry,

                        fontWeight: FontWeight.w600,

                        fontSize: 12,

                      ),

                    ),

                    const SizedBox(height: 4),

                    Row(

                      mainAxisAlignment: MainAxisAlignment.spaceBetween,

                      children: [

                        Text(

                          '$quantity × $unitPrice',

                          style: const TextStyle(color: _muted, fontSize: 11),

                        ),

                        Text(

                          subtotal,

                          style: const TextStyle(

                            color: _berry,

                            fontSize: 11,

                            fontWeight: FontWeight.w600,

                          ),

                        ),

                      ],

                    ),

                  ],

                ),

              );

            }),

          const Divider(color: _border, height: 15),

          _receiptRow('Subtotal', _formatRupiah(order['subtotal'])),

          _receiptRow('Biaya layanan', _formatRupiah(order['service_charge'])),

          _receiptRow('Pajak', _formatRupiah(order['tax'])),

          const Divider(color: _border, height: 22),

          _receiptRow('TOTAL', _formatRupiah(order['total']), isBold: true),

          const SizedBox(height: 16),

          const Center(

            child: Text(

              'Terima kasih telah memesan di Kedai Kopi Senja.',

              textAlign: TextAlign.center,

              style: TextStyle(color: _muted, fontSize: 10, height: 1.5),

            ),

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

          'Detail pesanan',

          style: TextStyle(fontWeight: FontWeight.bold),

        ),

        actions: [

          IconButton(

            tooltip: 'Perbarui status',

            onPressed: _isLoading ? null : _loadDetail,

            icon: const Icon(Icons.refresh),

          ),

        ],

      ),

      body: RefreshIndicator(

        color: _berry,

        onRefresh: _loadDetail,

        child: _isLoading && _order == null

            ? ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                children: const [

                  SizedBox(height: 190),

                  Center(

                    child: CircularProgressIndicator(

                      color: _berry,

                      strokeWidth: 2,

                    ),

                  ),

                  SizedBox(height: 15),

                  Center(

                    child: Text(

                      'Memuat detail pesanan...',

                      style: TextStyle(color: _muted, fontSize: 12),

                    ),

                  ),

                ],

              )

            : _errorMessage != null && _order == null

            ? ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                padding: const EdgeInsets.all(22),

                children: [

                  const SizedBox(height: 100),

                  const Icon(Icons.error_outline, color: _dustyRose, size: 45),

                  const SizedBox(height: 12),

                  Text(

                    _errorMessage!,

                    textAlign: TextAlign.center,

                    style: const TextStyle(color: _muted, fontSize: 12),

                  ),

                  const SizedBox(height: 15),

                  Center(

                    child: OutlinedButton.icon(

                      onPressed: _loadDetail,

                      icon: const Icon(Icons.refresh),

                      label: const Text('Coba lagi'),

                    ),

                  ),

                ],

              )

            : ListView(

                physics: const AlwaysScrollableScrollPhysics(),

                padding: const EdgeInsets.fromLTRB(20, 16, 20, 30),

                children: [

                  if (_errorMessage != null) ...[

                    Text(

                      _errorMessage!,

                      style: const TextStyle(

                        color: Colors.redAccent,

                        fontSize: 11,

                      ),

                    ),

                    const SizedBox(height: 10),

                  ],

                  if (_order != null) _buildReceipt(_order!),

                ],

              ),

      ),

    );

  }

}
