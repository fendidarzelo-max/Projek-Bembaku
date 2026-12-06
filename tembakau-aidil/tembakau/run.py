import uvicorn
import socket
import os
import webbrowser
import threading
import time

def find_available_port(start_port=8000):
    port = start_port
    while port < 9000:
        with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
            if s.connect_ex(('127.0.0.1', port)) != 0:
                return port
            port += 1
    return 8000

if __name__ == "__main__":
    port = find_available_port(8000)
    url = f"http://127.0.0.1:{port}"
    print("=" * 60)
    print(f"🌿 TEMBAKU ID - Tobacco Trading & Supply Platform")
    print(f"🚀 Server berjalan di: {url}")
    print(f"📖 Dokumentasi API Swagger: {url}/docs")
    print("=" * 60)
    
    # Auto launch browser in background after 1.5s
    def open_browser():
        time.sleep(1.5)
        webbrowser.open(url)
    
    threading.Thread(target=open_browser, daemon=True).start()
    
    uvicorn.run("main:app", host="127.0.0.1", port=port, reload=False, log_level="info")
