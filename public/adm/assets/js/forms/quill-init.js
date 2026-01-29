// Inisialisasi Quill
const quill = new Quill("#editor", {
    theme: "snow",
    modules: {
        toolbar: [
            [{ header: [1, 2, 3, false] }], // Heading
            ["bold", "italic", "underline"], // Pemformatan teks
            ["link", "image"], // Hyperlink dan gambar
            [{ list: "ordered" }, { list: "bullet" }], // Daftar
        ],
    },
});
