# Frontend Documentation - Kantin Fintech SMKN 64 Jakarta

## Overview
Frontend website Kantin Fintech SMKN 64 Jakarta dibangun menggunakan Laravel Blade dan Tailwind CSS dengan desain modern, elegan, dan profesional. Website ini menggunakan warna merah dan biru sebagai ciri khas visual dengan font Poppins.

## Struktur File

### Layout & Components
```
resources/views/
├── layouts/
│   └── app.blade.php          # Layout utama dengan Tailwind CSS
├── components/
│   ├── navigation.blade.php   # Navigation bar responsif
│   ├── footer.blade.php       # Footer informatif
│   └── alert.blade.php        # Komponen alert untuk notifikasi
├── auth/
│   ├── login.blade.php        # Halaman login
│   └── register.blade.php     # Halaman register
└── welcome.blade.php          # Landing page
```

### Routes
```
routes/web.php                 # Web routes untuk halaman frontend
```

## Fitur Utama

### 1. Layout Utama (`app.blade.php`)
- **Font Poppins**: Digunakan untuk seluruh teks
- **Responsive Design**: Menggunakan Tailwind CSS breakpoints
- **CSRF Protection**: Token untuk keamanan form
- **JavaScript Utilities**: 
  - `showAlert()`: Menampilkan notifikasi
  - `setLoading()`: Mengatur loading state button
  - CSRF token untuk AJAX requests

### 2. Navigation (`navigation.blade.php`)
- **Logo**: Gradient merah-biru dengan ikon
- **Responsive Menu**: Mobile-friendly dengan hamburger menu
- **Role-based Navigation**: Menu berbeda untuk setiap role
- **User Dropdown**: Profile dan logout options
- **Interactive Elements**: Hover effects dan transitions

### 3. Footer (`footer.blade.php`)
- **Brand Information**: Logo dan deskripsi
- **Social Media Links**: Twitter, Facebook, Instagram
- **Quick Links**: Tentang Kami, Cara Kerja, FAQ, Kontak
- **Support Links**: Bantuan, Panduan, Kebijakan Privasi
- **Copyright**: Informasi hak cipta

### 4. Authentication Pages

#### Login (`login.blade.php`)
- **Modern Design**: Card-based layout dengan gradient background
- **Form Validation**: Client-side dan server-side validation
- **Password Toggle**: Show/hide password functionality
- **Loading States**: Button loading saat submit
- **Error Handling**: Menampilkan error messages
- **Demo Accounts**: Informasi akun demo untuk testing
- **API Integration**: Menggunakan AuthController untuk login

#### Register (`register.blade.php`)
- **Student Registration**: Form khusus untuk pendaftaran siswa
- **Complete Form**: Username, NIS, Nama, Kelas, Password, Konfirmasi
- **Class Selection**: Dropdown untuk pilihan kelas
- **Validation**: Real-time validation feedback
- **Auto Wallet Creation**: Otomatis membuat wallet dengan saldo 0
- **API Integration**: Menggunakan AuthController untuk register

### 5. Landing Page (`welcome.blade.php`)
- **Hero Section**: Gradient background dengan call-to-action
- **Features Section**: 4 fitur utama dengan ikon
- **How It Works**: 3 langkah proses
- **CTA Section**: Call-to-action untuk register/login
- **Responsive Design**: Mobile-first approach

### 6. Alert System (`alert.blade.php`)
- **Multiple Types**: Success, Error, Warning, Info
- **Auto-hide**: Otomatis hilang setelah 5 detik
- **Manual Close**: Tombol close untuk menutup manual
- **Smooth Animations**: Transisi yang halus
- **Session-based**: Menggunakan Laravel session

## Warna dan Desain

### Color Palette
- **Primary Red**: `#dc2626` (red-600)
- **Primary Blue**: `#2563eb` (blue-600)
- **Gradient**: `from-red-600 to-blue-600`
- **Background**: `#f9fafb` (gray-50)
- **Text**: `#111827` (gray-900)

### Typography
- **Font Family**: Poppins (300, 400, 500, 600, 700)
- **Headings**: Font-weight 600-700
- **Body Text**: Font-weight 400-500

### Interactive Elements
- **Hover Effects**: Scale, color transitions
- **Focus States**: Ring effects untuk accessibility
- **Transitions**: 200ms duration untuk smooth UX
- **Loading States**: Spinner animations

## JavaScript Features

### Utility Functions
```javascript
// Show alert notification
showAlert(message, type = 'success')

// Set button loading state
setLoading(button, isLoading)

// CSRF token for AJAX
window.csrfToken
```

### Form Handling
- **AJAX Submission**: Menggunakan fetch API
- **Error Display**: Real-time error feedback
- **Loading States**: Visual feedback saat processing
- **Success Redirect**: Otomatis redirect setelah login/register

## Responsive Design

### Breakpoints
- **Mobile**: `< 768px`
- **Tablet**: `768px - 1024px`
- **Desktop**: `> 1024px`

### Mobile Features
- **Hamburger Menu**: Collapsible navigation
- **Touch-friendly**: Button sizes optimal untuk touch
- **Stacked Layout**: Single column layout di mobile

## API Integration

### Authentication Endpoints
- **Login**: `POST /api/login`
- **Register**: `POST /api/register`
- **Logout**: `POST /api/logout`

### Data Flow
1. User mengisi form
2. JavaScript mengirim data ke API
3. Server memproses dan mengembalikan response
4. Frontend menampilkan feedback
5. Redirect ke dashboard sesuai role

## Security Features

### CSRF Protection
- Token otomatis disertakan di setiap request
- Validasi server-side untuk keamanan

### Input Validation
- Client-side validation untuk UX
- Server-side validation untuk keamanan
- Real-time error feedback

### Session Management
- Token-based authentication dengan Sanctum
- Secure token storage di localStorage
- Automatic token refresh

## Performance Optimizations

### Asset Loading
- **Vite**: Fast build tool untuk development
- **Tailwind CSS**: Utility-first CSS framework
- **Font Loading**: Preconnect untuk Google Fonts

### Code Splitting
- **Component-based**: Modular component structure
- **Lazy Loading**: JavaScript loaded on demand
- **Minification**: Production-ready minified assets

## Browser Support

### Modern Browsers
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

### Features Used
- **CSS Grid**: Modern layout system
- **Flexbox**: Flexible box layout
- **CSS Custom Properties**: Dynamic styling
- **Fetch API**: Modern HTTP requests

## Development Workflow

### Setup
1. Install dependencies: `npm install`
2. Build assets: `npm run dev` (development) atau `npm run build` (production)
3. Start server: `php artisan serve`

### File Structure
```
resources/
├── css/
│   └── app.css              # Tailwind CSS imports
├── js/
│   └── app.js               # JavaScript entry point
└── views/                   # Blade templates
```

### Customization
- **Colors**: Edit `tailwind.config.js` untuk custom colors
- **Components**: Modify component files untuk styling changes
- **Layout**: Update `app.blade.php` untuk structural changes

## Testing

### Manual Testing
1. **Login Flow**: Test dengan akun demo
2. **Register Flow**: Test pendaftaran siswa baru
3. **Responsive**: Test di berbagai device sizes
4. **Browser Compatibility**: Test di berbagai browser

### Demo Accounts
- **Admin**: `admin` / `password`
- **Bank**: `bank` / `password`
- **Kantin**: `kantin` / `password`
- **Siswa**: `siswa` / `password`

## Future Enhancements

### Planned Features
- **Dark Mode**: Toggle dark/light theme
- **PWA Support**: Progressive Web App features
- **Offline Support**: Service worker implementation
- **Real-time Updates**: WebSocket integration
- **Advanced Animations**: Framer Motion integration

### Performance Improvements
- **Image Optimization**: WebP format support
- **Code Splitting**: Route-based code splitting
- **Caching**: Browser and server caching
- **CDN**: Content Delivery Network integration

## Troubleshooting

### Common Issues
1. **Assets Not Loading**: Run `npm run dev` or `npm run build`
2. **CSRF Token Error**: Check `meta[name="csrf-token"]` in layout
3. **API Connection**: Verify API endpoints and CORS settings
4. **Mobile Menu**: Check JavaScript console for errors

### Debug Tools
- **Browser DevTools**: Network, Console, Elements
- **Laravel Debug**: `APP_DEBUG=true` in `.env`
- **Tailwind Debug**: Use browser inspector for CSS classes

## Conclusion

Frontend Kantin Fintech SMKN 64 Jakarta dibangun dengan teknologi modern dan best practices. Desain yang responsif, performant, dan user-friendly memastikan pengalaman pengguna yang optimal di semua device dan browser. 