"""Simple static HTTP server for the cloned zha.com site."""
import http.server
import mimetypes
import os
import socketserver
from functools import partial

PORT = 8080
SITE_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "site")

mimetypes.add_type("model/gltf-binary", ".glb")
mimetypes.add_type("application/wasm", ".wasm")
mimetypes.add_type("font/woff2", ".woff2")
mimetypes.add_type("image/webp", ".webp")
mimetypes.add_type("image/avif", ".avif")
mimetypes.add_type("application/manifest+json", ".webmanifest")


class QuietHandler(http.server.SimpleHTTPRequestHandler):
    def end_headers(self):
        self.send_header("Cache-Control", "no-cache")
        super().end_headers()


if __name__ == "__main__":
    handler = partial(QuietHandler, directory=SITE_DIR)
    socketserver.TCPServer.allow_reuse_address = True
    with socketserver.TCPServer(("127.0.0.1", PORT), handler) as httpd:
        print(f"Serving {SITE_DIR} at http://127.0.0.1:{PORT}/", flush=True)
        httpd.serve_forever()
