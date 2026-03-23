<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    .chat-container { max-width: 800px; margin: 30px auto; background: white; border-radius: 20px; shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; display: flex; flex-direction: column; height: 70vh; }
    .chat-header { padding: 15px 25px; background: var(--restore-yellow); color: var(--restore-dark); display: flex; align-items: center; gap: 15px; border-bottom: 1px solid rgba(0,0,0,0.05); }
    .chat-messages { flex: 1; overflow-y: auto; padding: 20px; background: #f9f9f9; display: flex; flex-direction: column; gap: 15px; }
    
    /* Bong bóng tin nhắn */
    .msg { max-width: 70%; padding: 12px 18px; border-radius: 18px; font-size: 15px; position: relative; }
    .msg-in { align-self: flex-start; background: white; border: 1px solid #eee; border-bottom-left-radius: 2px; }
    .msg-out { align-self: flex-end; background: var(--restore-dark); color: white; border-bottom-right-radius: 2px; }
    
    .chat-footer { padding: 20px; background: white; border-top: 1px solid #eee; }
    .chat-input-group { background: #f4f4f4; border-radius: 12px; padding: 5px 15px; display: flex; align-items: center; }
    .chat-input { border: none; background: transparent; flex: 1; padding: 10px; outline: none; }
</style>

<div class="container">
    <div class="chat-container shadow-sm">
        <div class="chat-header">
            <a href="/PHAMTHANHLONG2280601786/chat" class="text-dark"><i class="fas fa-arrow-left"></i></a>
            <img src="https://ui-avatars.com/api/?name=User&background=random" class="rounded-circle" width="40">
            <h6 class="mb-0 fw-bold">Người bán (ID: <?= $receiverId ?>)</h6>
        </div>

        <div class="chat-messages" id="chatWindow">
            <div class="msg msg-in shadow-sm">Chào bạn, sản phẩm này còn không ạ?</div>
            
            <div class="msg msg-out shadow-sm">Chào bạn, máy vẫn còn nhé, bạn qua xem lúc nào được?</div>
        </div>

        <div class="chat-footer">
            <form action="/PHAMTHANHLONG2280601786/chat/sendMessage" method="POST">
                <input type="hidden" name="receiver_id" value="<?= $receiverId ?>">
                <div class="chat-input-group">
                    <input type="text" name="message" class="chat-input" placeholder="Nhập tin nhắn..." autocomplete="off" required>
                    <button type="submit" class="btn text-warning"><i class="fas fa-paper-plane fs-5"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Tự động cuộn xuống dưới cùng khi có tin nhắn
    var chatWindow = document.getElementById("chatWindow");
    chatWindow.scrollTop = chatWindow.scrollHeight;
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>