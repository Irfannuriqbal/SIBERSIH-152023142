# 🚀 GitHub Push Instructions

## Status:

✅ Project tersimpan di Git locally

- Branch: `main`
- Commit: `d7fa6a92 - SIBERSIH Project Final`
- Status: Siap untuk di-push ke GitHub

---

## 📋 Persyaratan:

### Langkah 1: Buat Repository di GitHub

1. Buka https://github.com/irfannuriqbal
2. Klik **New** (tombol hijau)
3. Buat repository dengan nama: **sibersih**
4. **JANGAN** initialize dengan README, .gitignore, atau LICENSE
5. Klik **Create repository**

---

## 🔐 Option A: Push menggunakan HTTPS (Recommended)

Jalankan command di PowerShell:

```powershell
cd "c:\Users\irfan\OneDrive\Documents\Irfan Nur Iqbal\KULIAH\Semester 6\KOMPUTASI AWAN\UTS\sibersih"

git remote remove origin  # Remove existing remote jika ada

git remote add origin https://github.com/irfannuriqbal/sibersih.git

git push -u origin main
```

**Saat diminta username & password:**

- Username: `irfannuriqbal` (username GitHub Anda)
- Password: Gunakan **Personal Access Token** (bukan password GitHub)

### Cara generate Personal Access Token:

1. Buka https://github.com/settings/tokens
2. Klik **Generate new token**
3. Pilih **Fine-grained tokens** atau **Tokens (classic)**
4. Beri nama: **SIBERSIH Project**
5. Expiration: **30 days** atau lebih
6. Permissions: Pilih **repo** (full control of private repositories)
7. Klik **Generate token**
8. **Copy** token (akan hilang setelah refresh)
9. Gunakan token sebagai password saat `git push`

---

## 🔑 Option B: Push menggunakan SSH (Advanced)

Jika sudah setup SSH key:

```powershell
# Change HTTPS remote ke SSH
git remote set-url origin git@github.com:irfannuriqbal/sibersih.git

# Push ke GitHub
git push -u origin main
```

---

## ✅ Verifikasi Push Berhasil

Setelah push, jalankan:

```powershell
git remote -v
```

Output seharusnya:

```
origin  https://github.com/irfannuriqbal/sibersih.git (fetch)
origin  https://github.com/irfannuriqbal/sibersih.git (push)
```

---

## 📝 Commit Info

```
Commit Hash: d7fa6a92
Message: SIBERSIH Project Final
Files Changed: 36
Additions: 11,126+
```

---

## 🎉 Selamat!

Setelah berhasil push:

1. Repository akan muncul di GitHub: https://github.com/irfannuriqbal/sibersih
2. Semua files, commits, dan history akan tersimpan di cloud
3. Anda bisa clone di device lain dengan: `git clone https://github.com/irfannuriqbal/sibersih.git`

---

## 🔧 Troubleshooting

### Problem: "Repository not found"

**Solution:**

- Pastikan repository sudah dibuat di GitHub
- Pastikan URL benar: `https://github.com/irfannuriqbal/sibersih.git`

### Problem: "Permission denied (publickey)"

**Solution:**

- Gunakan HTTPS method (Option A) daripada SSH
- Atau setup SSH keys di: https://github.com/settings/keys

### Problem: "fatal: could not read from remote repository"

**Solution:**

- Check internet connection
- Verify GitHub URL benar
- Pastikan repository sudah public atau private sesuai preferensi

---

**Untuk bantuan lebih lanjut:**

- GitHub Docs: https://docs.github.com/en/authentication
- SSH Setup: https://docs.github.com/en/authentication/connecting-to-github-with-ssh
