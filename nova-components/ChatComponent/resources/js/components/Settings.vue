<script setup>
// Import Vue and any necessary modules
import { ref } from 'vue';

const formData = ref({
  firstName: '',
  lastName: '',
  country: '',
  storeName: '',
  email: '',
  discordUsername: '',
  telegramUsername: '',
  profilePicture: null,
});
</script>

<template>
  <div class="settings-form">
    <h1 class="title">Seller Information</h1>
    <p class="description">Edit or modify important information regarding your account.</p>

    <form @submit.prevent="submitForm">
      <!-- Name Fields -->
      <div class="form-group row">
        <div class="field half">
          <label for="firstName">First Name *</label>
          <input v-model="formData.firstName" type="text" id="firstName" required />
        </div>
        <div class="field half">
          <label for="lastName">Last Name</label>
          <input v-model="formData.lastName" type="text" id="lastName" />
        </div>
      </div>

      <!-- Country Field -->
      <div class="form-group">
        <label for="country">Country *</label>
        <select v-model="formData.country" id="country" required>
          <!-- Placeholder for country options -->
          <option value="UAE">United Arab Emirates</option>
        </select>
      </div>

      <!-- Store Name -->
      <div class="form-group">
        <label for="storeName">Store Name</label>
        <input v-model="formData.storeName" type="text" id="storeName" />
      </div>

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">Email Address *</label>
        <input v-model="formData.email" type="email" id="email" required />
      </div>

      <!-- Profile Picture Upload -->
      <div class="form-group">
        <label for="profilePicture">Profile Picture</label>
        <div class="file-upload">
          <input type="file" @change="handleFileUpload" id="profilePicture" />
          <p class="file-upload-instructions">Click to upload or drag and drop</p>
          <p class="file-upload-note">SVG, PNG, JPG, or GIF (max. 800x400px)</p>
        </div>
      </div>

      <!-- Discord and Telegram Usernames -->
      <div class="form-group row">
        <div class="field half">
          <label for="discordUsername">Discord Username *</label>
          <input v-model="formData.discordUsername" type="text" id="discordUsername" required />
        </div>
        <div class="field half">
          <label for="telegramUsername">Telegram Username</label>


          <input v-model="formData.telegramUsername" type="text" id="telegramUsername" />
        </div>
      </div>

      <!-- Buttons -->
      <div class="form-group buttons">
        <button type="button" class="btn-cancel">Cancel</button>
        <button type="submit" class="btn-save">Save</button>
      </div>
    </form>
  </div>
</template>

<style scoped>
/* Overall Layout */
.settings-form {
  background-color: white;
  padding: 32px;
  border-radius: 8px;

  margin: auto;
}

/* Header */
.title {
  font-size: 1.75rem;
  font-weight: bold;
  margin-bottom: 0.5rem;
}
.description {
  font-size: 1rem;
  color: #6b7280;
  margin-bottom: 2rem;
}

/* Form Group Layout */
.form-group {
  margin-bottom: 1.5rem;
}
.row {
  display: flex;
  gap: 1rem;
}
.field.half {
  flex: 1;
}

/* Labels and Inputs */
label {
  font-weight: 600;
  margin-bottom: 0.5rem;
  display: block;
  color: #374151;
}
input, select {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 1rem;
}

/* File Upload Section */
.file-upload {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 1.5rem;
  border: 2px dashed #d1d5db;

  border-radius: 6px;
  color: #6b7280;
  text-align: center;
}
.file-upload-instructions {
  font-size: 0.875rem;
  color: #3b82f6;
  cursor: pointer;
}
.file-upload-note {
  font-size: 0.75rem;
  color: #9ca3af;
}

/* Buttons */
.buttons {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;}
.btn-save {
  background-color: #2563eb;
  color: white;
  padding: 0.75rem 1.5rem;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  border: none;
}
.btn-cancel {
  background-color: transparent;
  color: #374151;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  cursor: pointer;
  border: 1px solid #d1d5db;
  border-radius: 6px;
}
</style>
