document.addEventListener('DOMContentLoaded', function() {
  const chatWindow = document.getElementById('chatWindow');
  const messageInput = document.getElementById('messageInput');
  const sendButton = document.getElementById('sendButton');
  
  // Sample messages to start the conversation
  const initialMessages = [
      {
          text: "Hey there! 👋",
          type: "received",
          time: "10:00 AM"
      },
      {
          text: "Welcome to WhatsApp Clone!",
          type: "received",
          time: "10:01 AM"
      },
      {
          text: "Hi! This looks great!",
          type: "sent",
          time: "10:02 AM",
          status: "✓✓"
      }
  ];
  
  // Initialize chat with sample messages
  initialMessages.forEach(msg => {
      addMessage(msg.text, msg.type, msg.time, msg.status);
  });
  
  // Scroll to bottom initially
  scrollToBottom();
  
  // Send message on button click
  sendButton.addEventListener('click', sendMessage);
  
  // Send message on Enter key
  messageInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
          sendMessage();
      }
  });
  
  function sendMessage() {
      const text = messageInput.value.trim();
      if (text === '') return;
      
      const time = getCurrentTime();
      addMessage(text, 'sent', time, '✓');
      messageInput.value = '';
      scrollToBottom();
      
      // Show typing indicator
      showTypingIndicator();
      
      // Simulate reply after 1-3 seconds
      setTimeout(() => {
          removeTypingIndicator();
          const replies = getRandomReplies();
          const replyTime = getCurrentTime();
          addMessage(replies.text, 'received', replyTime);
          scrollToBottom();
          
          // Update sent message status to delivered
          updateLastMessageStatus('✓✓');
      }, 1000 + Math.random() * 2000);
  }
  
  function addMessage(text, type, time, status = '') {
      const messageDiv = document.createElement('div');
      messageDiv.className = `message ${type}`;
      
      messageDiv.innerHTML = `
          ${text}
          <span class="message-time">${time} ${type === 'sent' ? `<span class="message-status">${status}</span>` : ''}</span>
      `;
      
      chatWindow.appendChild(messageDiv);
      
      // Add animation
      messageDiv.style.animation = 'messageIn 0.3s ease-out';
  }
  
  function showTypingIndicator() {
      // Remove any existing typing indicator
      removeTypingIndicator();
      
      const typingDiv = document.createElement('div');
      typingDiv.className = 'typing-indicator';
      typingDiv.innerHTML = `
          <div class="typing-dots">
              <div class="typing-dot"></div>
              <div class="typing-dot"></div>
              <div class="typing-dot"></div>
          </div>
      `;
      
      chatWindow.appendChild(typingDiv);
      scrollToBottom();
  }
  
  function removeTypingIndicator() {
      const typingIndicator = document.querySelector('.typing-indicator');
      if (typingIndicator) {
          typingIndicator.remove();
      }
  }
  
  function updateLastMessageStatus(status) {
      const sentMessages = document.querySelectorAll('.message.sent');
      if (sentMessages.length > 0) {
          const lastMessage = sentMessages[sentMessages.length - 1];
          const statusSpan = lastMessage.querySelector('.message-status');
          if (statusSpan) {
              statusSpan.textContent = status;
              
              // Add animation to status update
              statusSpan.style.animation = 'none';
              void statusSpan.offsetWidth; // Trigger reflow
              statusSpan.style.animation = 'pulse 0.5s';
          }
      }
  }
  
  function scrollToBottom() {
      chatWindow.scrollTo({
          top: chatWindow.scrollHeight,
          behavior: 'smooth'
      });
  }
  
  function getCurrentTime() {
      const now = new Date();
      let hours = now.getHours();
      const minutes = now.getMinutes().toString().padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      
      hours = hours % 12;
      hours = hours ? hours : 12; // the hour '0' should be '12'
      
      return `${hours}:${minutes} ${ampm}`;
  }
  
  function getRandomReplies() {
      const replies = [
          { text: "Hi there! How are you doing today? 😊", delay: 1 },
          { text: "That's interesting! Tell me more about it.", delay: 1 },
          { text: "I'm doing well, thanks for asking! 🌟", delay: 1 },
          { text: "Have you seen the latest news? It's pretty wild!", delay: 1 },
          { text: "I was just thinking about you! What a coincidence!", delay: 1 },
          { text: "Let's meet up soon! I miss our conversations.", delay: 1 },
          { text: "Did you try that new restaurant downtown?", delay: 1 },
          { text: "I'm currently listening to some great music. 🎶", delay: 1 },
          { text: "The weather is beautiful today, isn't it? ☀️", delay: 1 },
          { text: "I just finished reading an amazing book. Want recommendations?", delay: 1 },
          { text: "Sorry for the late reply! I was in a meeting.", delay: 1 },
          { text: "What are your plans for the weekend?", delay: 1 },
          { text: "I'm so excited for our upcoming trip! ✈️", delay: 1 },
          { text: "Can you believe it's already almost the end of the year?", delay: 1 },
          { text: "I just tried a new recipe and it turned out great! 🍳", delay: 1 },
          { text: "Do you have any exciting news to share?", delay: 1 },
          { text: "I think we should catch up over coffee soon.", delay: 1 },
          { text: "What's your favorite movie of all time?", delay: 1 },
          { text: "I'm learning a new skill and it's challenging but fun!", delay: 1 },
          { text: "Remember that time we went on that adventure? Good times!", delay: 1 }
      ];
      
      return replies[Math.floor(Math.random() * replies.length)];
  }
  
  // Add animation for status updates
  const style = document.createElement('style');
  style.textContent = `
      @keyframes pulse {
          0% { transform: scale(1); }
          50% { transform: scale(1.3); }
          100% { transform: scale(1); }
      }
  `;
  document.head.appendChild(style);
});