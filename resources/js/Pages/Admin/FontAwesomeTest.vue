<template>
  <AdminLayout current-page="FontAwesome Test">
    <div class="space-y-6">
      <!-- Table Section -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
              <i class="fas fa-table mr-3 text-blue-600"></i>
              Sample Data Table
            </h2>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center text-sm font-medium">
              <i class="fas fa-plus mr-2"></i>
              Add New
            </button>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-gray-100 border-b-2 border-gray-200">
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Role</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(item, index) in tableData" :key="item.id" :class="[
                'border-b border-gray-100 hover:bg-blue-50 transition-colors',
                index % 2 === 0 ? 'bg-white' : 'bg-gray-50'
              ]">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ item.id }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">
                  <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br flex items-center justify-center text-white text-xs font-bold mr-3" :class="item.avatarBg">
                      {{ item.initials }}
                    </div>
                    <span class="font-medium">{{ item.name }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ item.email }}</td>
                <td class="px-6 py-4 text-sm">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="getRoleClass(item.role)">
                    {{ item.role }}
                  </span>
                </td>
                <td class="px-6 py-4 text-sm">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold flex items-center w-fit" :class="getStatusClass(item.status)">
                    <i :class="['fas w-3 h-3 mr-1.5', item.status === 'Active' ? 'fa-check-circle' : 'fa-circle']"></i>
                    {{ item.status }}
                  </span>
                </td>
                <td class="px-6 py-4 text-sm">
                  <div class="flex items-center justify-center gap-2">
                    <!-- View Button -->
                    <button class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors" title="View">
                      <i class="fas fa-eye"></i>
                    </button>
                    <!-- Edit Button -->
                    <button class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-colors" title="Edit">
                      <i class="fas fa-edit"></i>
                    </button>
                    <!-- Delete Button -->
                    <button class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors" title="Delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <Pagination
          :from="1"
          :to="5"
          :total="tableData.length"
          :links="paginationLinks"
        />
      </div>

      <h1 class="text-3xl font-bold text-gray-900">FontAwesome Test Page</h1>

      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">FontAwesome Icons Test</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <div class="flex items-center space-x-2">
            <i class="fas fa-home text-blue-600"></i>
            <span>fa-home</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-user text-green-600"></i>
            <span>fa-user</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-cog text-purple-600"></i>
            <span>fa-cog</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-heart text-red-600"></i>
            <span>fa-heart</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-star text-yellow-600"></i>
            <span>fa-star</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-envelope text-indigo-600"></i>
            <span>fa-envelope</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-shopping-cart text-orange-600"></i>
            <span>fa-shopping-cart</span>
          </div>

          <div class="flex items-center space-x-2">
            <i class="fas fa-chart-bar text-teal-600"></i>
            <span>fa-chart-bar</span>
          </div>
        </div>

        <div class="mt-6 p-4 bg-gray-100 rounded">
          <p class="text-sm text-gray-600">
            Если вы видите иконки выше, значит FontAwesome работает корректно.
            Если вместо иконок отображаются пустые квадраты или символы,
            значит FontAwesome не загружается.
          </p>
        </div>
        <!-- ckeditor -->
        <div class="mt-6 p-4 bg-gray-100 rounded">
          <CKEditor v-model="formData.ckeditor" />
        </div>
        

        <div class="mt-6 flex space-x-4">
          <Link class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
            :href="route('admin.fontawesome-test-checkSweet', { type: 'info' })">
          Check Info
          </Link>
          <Link class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition"
            :href="route('admin.fontawesome-test-checkSweet', { type: 'success' })">
          Check Success
          </Link>
          <Link class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition"
            :href="route('admin.fontawesome-test-checkSweet', { type: 'error' })">
          Check Error
          </Link>
          <Link class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition"
            :href="route('admin.fontawesome-test-checkSweet', { type: 'warning' })">
          Check Warning
          </Link>
        </div>
        <!-- Open Modal Button -->
        <button class="mt-6 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition"
          @click="showModal = true">
          Open Modal
        </button>

        <Modal :show="showModal" @close="showModal = false" maxWidth="3xl" bgTitleColor="bg-indigo-600">
          <template #title>Modal Title</template>
          <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition"
            @click="showModal = false">
            Close
          </button>
        </Modal>

        <!-- Form Inputs Test Section -->
        <div class="mt-8 p-6 bg-gray-50 rounded-lg">
          <h3 class="text-lg font-semibold mb-6 text-gray-800">Form Inputs Test</h3>
          
          <form @submit.prevent="submitForm" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              
              <!-- Text Input -->
              <div>
                <label for="textInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-font text-blue-500"></i> Text Input
                </label>
                <input 
                  type="text" 
                  id="textInput"
                  v-model="formData.textInput"
                  placeholder="Введите текст..."
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
              </div>

              <!-- Email Input -->
              <div>
                <label for="emailInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-envelope text-red-500"></i> Email Input
                </label>
                <input 
                  type="email" 
                  id="emailInput"
                  v-model="formData.emailInput"
                  placeholder="example@email.com"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                />
              </div>

              <!-- Password Input -->
              <div>
                <label for="passwordInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-lock text-green-500"></i> Password Input
                </label>
                <input 
                  type="password" 
                  id="passwordInput"
                  v-model="formData.passwordInput"
                  placeholder="Введите пароль..."
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                />
              </div>

              <!-- Number Input -->
              <div>
                <label for="numberInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-hashtag text-purple-500"></i> Number Input
                </label>
                <input 
                  type="number" 
                  id="numberInput"
                  v-model="formData.numberInput"
                  placeholder="123"
                  min="0"
                  max="1000"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                />
              </div>

              <!-- Date Input -->
              <div>
                <label for="dateInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-calendar text-indigo-500"></i> Date Input
                </label>
                <input 
                  type="date" 
                  id="dateInput"
                  v-model="formData.dateInput"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                />
              </div>

              <!-- Time Input -->
              <div>
                <label for="timeInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-clock text-orange-500"></i> Time Input
                </label>
                <input 
                  type="time" 
                  id="timeInput"
                  v-model="formData.timeInput"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                />
              </div>

              <!-- URL Input -->
              <div>
                <label for="urlInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-link text-teal-500"></i> URL Input
                </label>
                <input 
                  type="url" 
                  id="urlInput"
                  v-model="formData.urlInput"
                  placeholder="https://example.com"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                />
              </div>

              <!-- Tel Input -->
              <div>
                <label for="telInput" class="block text-sm font-medium text-gray-700 mb-2">
                  <i class="fas fa-phone text-pink-500"></i> Phone Input
                </label>
                <input 
                  type="tel" 
                  id="telInput"
                  v-model="formData.telInput"
                  @input="handlePhoneInput"
                  placeholder="+7 (999) 123-45-67"
                  maxlength="18"
                  inputmode="tel"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                />
              </div>

            </div>

            <!-- Select Dropdown -->
            <div>
              <label for="selectInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-list text-gray-600"></i> Select Dropdown
              </label>
              <select 
                id="selectInput"
                v-model="formData.selectInput"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
              >
                <option value="">Выберите опцию...</option>
                <option value="option1">Опция 1</option>
                <option value="option2">Опция 2</option>
                <option value="option3">Опция 3</option>
              </select>
            </div>

            <!-- Multiselect Dropdown -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-tasks text-cyan-600"></i> Multiselect Dropdown
              </label>
              <MultiBaseSelect
                v-model="formData.multiselectInput"
                :options="multiselectOptions"
                placeholder="Выберите направления"
              />
            </div>

            <!-- Textarea -->
            <div>
              <label for="textareaInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-align-left text-blue-600"></i> Textarea
              </label>
              <textarea 
                id="textareaInput"
                v-model="formData.textareaInput"
                rows="4"
                placeholder="Введите многострочный текст..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              ></textarea>
            </div>

            <!-- Checkboxes -->
            <div>
              <span class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-check-square text-green-600"></i> Checkboxes
              </span>
              <div class="space-y-2">
                <label class="flex items-center">
                  <input 
                    type="checkbox" 
                    v-model="formData.checkbox1"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                  />
                  <span class="ml-2 text-sm text-gray-600">Checkbox 1</span>
                </label>
                <label class="flex items-center">
                  <input 
                    type="checkbox" 
                    v-model="formData.checkbox2"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                  />
                  <span class="ml-2 text-sm text-gray-600">Checkbox 2</span>
                </label>
              </div>
            </div>

            <!-- Radio Buttons -->
            <div>
              <span class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-dot-circle text-purple-600"></i> Radio Buttons
              </span>
              <div class="space-y-2">
                <label class="flex items-center">
                  <input 
                    type="radio" 
                    value="radio1"
                    v-model="formData.radioInput"
                    class="border-gray-300 text-purple-600 shadow-sm focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50"
                  />
                  <span class="ml-2 text-sm text-gray-600">Radio Option 1</span>
                </label>
                <label class="flex items-center">
                  <input 
                    type="radio" 
                    value="radio2"
                    v-model="formData.radioInput"
                    class="border-gray-300 text-purple-600 shadow-sm focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50"
                  />
                  <span class="ml-2 text-sm text-gray-600">Radio Option 2</span>
                </label>
              </div>
            </div>

            <!-- Range Input -->
            <div>
              <label for="rangeInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-sliders-h text-yellow-600"></i> Range Input: {{ formData.rangeInput }}
              </label>
              <input 
                type="range" 
                id="rangeInput"
                v-model="formData.rangeInput"
                min="0"
                max="100"
                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer"
              />
            </div>

            <!-- File Input -->
            <div>
              <label for="fileInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-file-upload text-indigo-600"></i> File Input
              </label>
              <input 
                type="file" 
                id="fileInput"
                @change="handleFileChange"
                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
              />
            </div>

            <!-- Multi File Input -->
            <div>
              <label for="multiFileInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-file-upload text-indigo-600"></i> Multi File Input
              </label>

              <div class="space-y-3">
                <div class="flex items-center gap-3">
                  <input
                    ref="multiFileInputRef"
                    type="file"
                    id="multiFileInput"
                    multiple
                    @change="handleMultiFileSelect"
                    class="sr-only"
                  />
                  <button
                    type="button"
                    @click="openMultiFilePicker"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors text-sm"
                  >
                    <i class="fas fa-plus mr-2"></i>
                    Добавить файлы
                  </button>
                  <span class="text-xs text-gray-500">Можно добавлять файлы по одному или сразу несколько</span>
                </div>

                <div v-if="selectedFiles.length > 0" class="space-y-2">
                  <div
                    v-for="(item, index) in selectedFiles"
                    :key="item.id"
                    class="flex items-center justify-between gap-3 px-3 py-2 bg-white border border-gray-200 rounded-md hover:border-indigo-300"
                  >
                    <div class="min-w-0 flex items-center gap-3">
                      <div class="w-9 h-9 rounded-md bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <i :class="['fas', getFileIconClass(item.file)]"></i>
                      </div>
                      <div class="min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">{{ item.file.name }}</div>
                        <div class="text-xs text-gray-500">
                          {{ formatFileSize(item.file.size) }} • {{ item.file.type || 'Неизвестный тип' }}
                        </div>
                      </div>
                    </div>
                    <button
                      type="button"
                      @click="removeSelectedFile(index)"
                      class="text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md p-2 transition-colors"
                      title="Удалить файл"
                    >
                      <i class="fas fa-times"></i>
                    </button>
                  </div>
                </div>

                <div v-if="fileErrors.length > 0" class="space-y-1">
                  <div v-for="error in fileErrors" :key="error" class="text-sm text-red-600 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ error }}
                  </div>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-500">
                  <span>Файлы до 10MB, дубликаты автоматически отфильтровываются</span>
                  <span v-if="selectedFiles.length > 0" class="font-medium text-gray-700">
                    {{ selectedFiles.length }} {{ selectedFiles.length === 1 ? 'файл' : selectedFiles.length < 5 ? 'файла' : 'файлов' }}
                  </span>
                </div>

                <div v-if="selectedFiles.length > 0" class="flex gap-2">
                  <button
                    type="button"
                    @click="clearAllFiles"
                    class="px-3 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition-colors text-sm"
                  >
                    <i class="fas fa-trash mr-1"></i>
                    Очистить список
                  </button>
                </div>
              </div>
            </div>

            <!-- Color Input -->
            <div>
              <label for="colorInput" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-palette text-pink-600"></i> Color Input
              </label>
              <div class="flex items-center space-x-3">
                <input 
                  type="color" 
                  id="colorInput"
                  v-model="formData.colorInput"
                  class="h-10 w-20 border border-gray-300 rounded cursor-pointer"
                />
                <span class="text-sm text-gray-600">{{ formData.colorInput }}</span>
              </div>
            </div>

            <!-- Image Gallery -->
            <div>
              <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <i class="fas fa-images mr-2 text-sky-500"></i>
                Галерея изображений
              </h3>
              
              <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <!-- Existing Images -->
                <div
                  v-for="(image, index) in selectedImages"
                  :key="index"
                  class="relative group aspect-square bg-gray-100 rounded-lg overflow-hidden hover:shadow-md transition-shadow"
                >
                  <img
                    :src="image.preview"
                    :alt="`Image ${index + 1}`"
                    class="w-full h-full object-cover"
                  />
                  <!-- Delete button -->
                  <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 flex items-center justify-center">
                    <button
                      type="button"
                      @click="removeSelectedImage(index)"
                      class="opacity-0 group-hover:opacity-100 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 transition-all duration-200 transform scale-90 hover:scale-100"
                      title="Удалить изображение"
                    >
                      <i class="fas fa-times text-sm"></i>
                    </button>
                  </div>
                  <!-- Image info overlay -->
                  <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-60 text-white p-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="text-xs truncate">{{ image.file.name }}</div>
                    <div class="text-xs text-gray-300">{{ formatFileSize(image.file.size) }}</div>
                  </div>
                </div>
                
                <!-- Add new image button -->
                <label class="relative aspect-square bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg hover:border-sky-400 hover:bg-sky-50 transition-colors cursor-pointer group">
                  <input
                    ref="imageInput"
                    type="file"
                    accept="image/*"
                    multiple
                    @change="handleImageSelect"
                    class="sr-only"
                  />
                  <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-sky-500 transition-colors">
                    <i class="fas fa-plus text-2xl mb-2"></i>
                    <span class="text-sm font-medium">Добавить фото</span>
                  </div>
                </label>
              </div>
              
              <div v-if="imageErrors.length > 0" class="mt-3 space-y-1">
                <div v-for="error in imageErrors" :key="error" class="text-sm text-red-600 flex items-center">
                  <i class="fas fa-exclamation-circle mr-1"></i>
                  {{ error }}
                </div>
              </div>
              
              <div class="mt-3 flex items-center justify-between text-sm text-gray-500">
                <span>Выберите изображения (JPEG, PNG, GIF, максимум 2MB каждое)</span>
                <span v-if="selectedImages.length > 0" class="font-medium">
                  {{ selectedImages.length }} {{ selectedImages.length === 1 ? 'изображение' : selectedImages.length < 5 ? 'изображения' : 'изображений' }}
                </span>
              </div>

              <!-- Image Preview Actions -->
              <div v-if="selectedImages.length > 0" class="mt-4 flex space-x-3">
                <button
                  type="button"
                  @click="clearAllImages"
                  class="px-3 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition-colors text-sm"
                >
                  <i class="fas fa-trash mr-1"></i>
                  Очистить все
                </button>
                <button
                  type="button"
                  @click="previewAllImages"
                  class="px-3 py-2 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition-colors text-sm"
                >
                  <i class="fas fa-eye mr-1"></i>
                  Предпросмотр
                </button>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
              <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200"
              >
                <i class="fas fa-paper-plane mr-2"></i>
                Отправить форму
              </button>
            </div>

            <!-- Form Data Display -->
            <div class="mt-6 p-4 bg-white rounded border">
              <h4 class="text-md font-semibold mb-3 text-gray-800">
                <i class="fas fa-eye text-blue-500"></i> Данные формы (в реальном времени):
              </h4>
              <pre class="text-xs bg-gray-100 p-3 rounded overflow-x-auto">{{ JSON.stringify(formData, null, 2) }}</pre>
            </div>
          </form>
        </div>

        <!-- Tailwind CSS Color Palette Dashboard -->
        <div class="mt-8 p-6 bg-gray-50 rounded-lg">
          <h3 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
            <i class="fas fa-palette mr-3 text-indigo-600"></i>
            Tailwind CSS Цветовые Гаммы
          </h3>
          
          <div class="space-y-8">
            
            <!-- Gray Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-gray-700">Gray (Серый)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'gray-' + shade" 
                     class="text-center">
                  <div :class="`bg-gray-${shade} h-16 rounded-lg border border-gray-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-gray-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">gray-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Red Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-red-700">Red (Красный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'red-' + shade" 
                     class="text-center">
                  <div :class="`bg-red-${shade} h-16 rounded-lg border border-red-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-red-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">red-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Orange Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-orange-700">Orange (Оранжевый)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'orange-' + shade" 
                     class="text-center">
                  <div :class="`bg-orange-${shade} h-16 rounded-lg border border-orange-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-orange-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">orange-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Amber Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-amber-700">Amber (Янтарный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'amber-' + shade" 
                     class="text-center">
                  <div :class="`bg-amber-${shade} h-16 rounded-lg border border-amber-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 600 ? 'text-white text-xs' : 'text-amber-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">amber-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Yellow Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-yellow-600">Yellow (Жёлтый)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'yellow-' + shade" 
                     class="text-center">
                  <div :class="`bg-yellow-${shade} h-16 rounded-lg border border-yellow-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 600 ? 'text-white text-xs' : 'text-yellow-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">yellow-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Lime Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-lime-700">Lime (Лайм)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'lime-' + shade" 
                     class="text-center">
                  <div :class="`bg-lime-${shade} h-16 rounded-lg border border-lime-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-lime-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">lime-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Green Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-green-700">Green (Зелёный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'green-' + shade" 
                     class="text-center">
                  <div :class="`bg-green-${shade} h-16 rounded-lg border border-green-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-green-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">green-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Emerald Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-emerald-700">Emerald (Изумрудный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'emerald-' + shade" 
                     class="text-center">
                  <div :class="`bg-emerald-${shade} h-16 rounded-lg border border-emerald-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-emerald-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">emerald-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Teal Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-teal-700">Teal (Сине-зелёный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'teal-' + shade" 
                     class="text-center">
                  <div :class="`bg-teal-${shade} h-16 rounded-lg border border-teal-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-teal-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">teal-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Cyan Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-cyan-700">Cyan (Циан)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'cyan-' + shade" 
                     class="text-center">
                  <div :class="`bg-cyan-${shade} h-16 rounded-lg border border-cyan-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-cyan-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">cyan-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Sky Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-sky-700">Sky (Небесный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'sky-' + shade" 
                     class="text-center">
                  <div :class="`bg-sky-${shade} h-16 rounded-lg border border-sky-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-sky-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">sky-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Blue Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-blue-700">Blue (Синий)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'blue-' + shade" 
                     class="text-center">
                  <div :class="`bg-blue-${shade} h-16 rounded-lg border border-blue-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-blue-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">blue-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Indigo Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-indigo-700">Indigo (Индиго)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'indigo-' + shade" 
                     class="text-center">
                  <div :class="`bg-indigo-${shade} h-16 rounded-lg border border-indigo-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-indigo-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">indigo-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Violet Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-violet-700">Violet (Фиолетовый)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'violet-' + shade" 
                     class="text-center">
                  <div :class="`bg-violet-${shade} h-16 rounded-lg border border-violet-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-violet-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">violet-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Purple Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-purple-700">Purple (Пурпурный)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'purple-' + shade" 
                     class="text-center">
                  <div :class="`bg-purple-${shade} h-16 rounded-lg border border-purple-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-purple-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">purple-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Fuchsia Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-fuchsia-700">Fuchsia (Фуксия)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'fuchsia-' + shade" 
                     class="text-center">
                  <div :class="`bg-fuchsia-${shade} h-16 rounded-lg border border-fuchsia-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-fuchsia-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">fuchsia-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Pink Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-pink-700">Pink (Розовый)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'pink-' + shade" 
                     class="text-center">
                  <div :class="`bg-pink-${shade} h-16 rounded-lg border border-pink-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-pink-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">pink-{{ shade }}</code>
                </div>
              </div>
            </div>

            <!-- Rose Colors -->
            <div>
              <h4 class="text-lg font-semibold mb-4 text-rose-700">Rose (Роза)</h4>
              <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                <div v-for="shade in colorShades" 
                     :key="'rose-' + shade" 
                     class="text-center">
                  <div :class="`bg-rose-${shade} h-16 rounded-lg border border-rose-200 mb-2 flex items-center justify-center`">
                    <span :class="shade >= 500 ? 'text-white text-xs' : 'text-rose-800 text-xs'">{{ shade }}</span>
                  </div>
                  <code class="text-xs text-gray-600">rose-{{ shade }}</code>
                </div>
              </div>
            </div>

          </div>

          <!-- Color Usage Examples -->
          <div class="mt-8 p-6 bg-white rounded-lg border">
            <h4 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
              <i class="fas fa-code mr-2 text-purple-600"></i>
              Примеры использования
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              
              <!-- Background Colors -->
              <div>
                <h5 class="font-medium text-gray-700 mb-3">Фоновые цвета</h5>
                <div class="space-y-2 text-sm">
                  <div class="flex items-center space-x-2">
                    <div class="bg-blue-500 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">bg-blue-500</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="bg-green-600 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">bg-green-600</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="bg-red-400 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">bg-red-400</code>
                  </div>
                </div>
              </div>

              <!-- Text Colors -->
              <div>
                <h5 class="font-medium text-gray-700 mb-3">Цвета текста</h5>
                <div class="space-y-2 text-sm">
                  <div class="flex items-center space-x-2">
                    <span class="text-blue-500">Текст</span>
                    <code class="text-gray-600">text-blue-500</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <span class="text-green-600">Текст</span>
                    <code class="text-gray-600">text-green-600</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <span class="text-red-400">Текст</span>
                    <code class="text-gray-600">text-red-400</code>
                  </div>
                </div>
              </div>

              <!-- Border Colors -->
              <div>
                <h5 class="font-medium text-gray-700 mb-3">Цвета границ</h5>
                <div class="space-y-2 text-sm">
                  <div class="flex items-center space-x-2">
                    <div class="border-2 border-blue-500 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">border-blue-500</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="border-2 border-green-600 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">border-green-600</code>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="border-2 border-red-400 w-4 h-4 rounded"></div>
                    <code class="text-gray-600">border-red-400</code>
                  </div>
                </div>
              </div>

            </div>
            
            <div class="mt-4 p-3 bg-blue-50 rounded text-sm text-blue-800">
              <i class="fas fa-info-circle mr-1"></i>
              <strong>Совет:</strong> Номера оттенков от 50 (самый светлый) до 900 (самый тёмный). 
              500 - это базовый цвет каждой гаммы.
            </div>
          </div>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import CKEditor from '@/Components/CKEditor.vue';
import Modal from '@/Components/Modal.vue';
import MultiBaseSelect from '@/Components/MultiBaseSelect.vue';
import Pagination from '@/Components/Admin/Pagination.vue';
import { ref, reactive, compile, computed } from 'vue';
import { Link } from '@inertiajs/vue3'

const showModal = ref(false);

// Sample table data
const tableData = [
  {
    id: 1,
    name: 'John Doe',
    email: 'john.doe@example.com',
    role: 'Admin',
    status: 'Active',
    initials: 'JD',
    avatarBg: 'from-blue-500 to-blue-600'
  },
  {
    id: 2,
    name: 'Jane Smith',
    email: 'jane.smith@example.com',
    role: 'Editor',
    status: 'Active',
    initials: 'JS',
    avatarBg: 'from-purple-500 to-purple-600'
  },
  {
    id: 3,
    name: 'Michael Johnson',
    email: 'michael.j@example.com',
    role: 'Viewer',
    status: 'Inactive',
    initials: 'MJ',
    avatarBg: 'from-green-500 to-green-600'
  },
  {
    id: 4,
    name: 'Emily Wilson',
    email: 'emily.wilson@example.com',
    role: 'Editor',
    status: 'Active',
    initials: 'EW',
    avatarBg: 'from-pink-500 to-pink-600'
  },
  {
    id: 5,
    name: 'David Brown',
    email: 'david.brown@example.com',
    role: 'Viewer',
    status: 'Active',
    initials: 'DB',
    avatarBg: 'from-orange-500 to-orange-600'
  }
];

// Methods for role and status styling
const getRoleClass = (role) => {
  const roleClasses = {
    'Admin': 'bg-red-100 text-red-800',
    'Editor': 'bg-blue-100 text-blue-800',
    'Viewer': 'bg-gray-100 text-gray-800'
  };
  return roleClasses[role] || 'bg-gray-100 text-gray-800';
};

const getStatusClass = (status) => {
  return status === 'Active' 
    ? 'bg-green-100 text-green-800' 
    : 'bg-gray-100 text-gray-800';
};

// Реактивные данные формы
const formData = reactive({
  textInput: '',
  ckeditor: '',
  emailInput: '',
  passwordInput: '',
  numberInput: null,
  dateInput: '',
  timeInput: '',
  urlInput: '',
  telInput: '',
  selectInput: '',
  multiselectInput: [],
  multiFilesInput: computed(() => selectedFiles.value.map(item => item.file.name).join(', ')),
  galleryInput: computed(() => selectedImages.value.map(img => img.file.name).join(', ')),
  textareaInput: '',
  checkbox1: false,
  checkbox2: false,
  radioInput: '',
  rangeInput: 50,
  colorInput: '#3b82f6'
});

// Данные для галереи изображений
const selectedImages = ref([]);
const imageErrors = ref([]);
const imageInput = ref(null);
const selectedFiles = ref([]);
const fileErrors = ref([]);
const multiFileInputRef = ref(null);

// Цветовые оттенки для дашборда
const colorShades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900];
// Пагинация для примера
const paginationLinks = [
  { label: '&laquo; Назад', url: null, active: false },
  { label: '1', url: '#', active: true },
  { label: '2', url: '#', active: false },
  { label: 'Вперёд &raquo;', url: '#', active: false }
];


const multiselectOptions = [
  { label: 'Frontend', value: 'frontend' },
  { label: 'Backend', value: 'backend' },
  { label: 'DevOps', value: 'devops' },
  { label: 'QA', value: 'qa' },
  { label: 'Design', value: 'design' }
];

// Методы для обработки формы
const submitForm = () => {
  const submitData = {
    ...formData,
    files: selectedFiles.value.map(item => ({
      name: item.file.name,
      size: item.file.size,
      type: item.file.type,
      lastModified: item.file.lastModified
    })),
    fileCount: selectedFiles.value.length,
    images: selectedImages.value.map(img => ({
      name: img.file.name,
      size: img.file.size,
      type: img.file.type,
      lastModified: img.file.lastModified
    })),
    imageCount: selectedImages.value.length
  };
  
  console.log('Form submitted:', submitData);
  console.log('Selected files:', selectedFiles.value.map(item => item.file));
  console.log('Selected image files:', selectedImages.value.map(img => img.file));
  alert(`Форма отправлена. Файлов: ${selectedFiles.value.length}, изображений: ${selectedImages.value.length}. Проверьте консоль браузера для просмотра данных.`);
};

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    console.log('Selected file:', file);
    alert(`Выбран файл: ${file.name}`);
  }
};

const formatPhoneNumber = (value) => {
  let digits = value.replace(/\D/g, '');

  if (!digits) {
    return '';
  }

  // Нормализуем начало номера к российскому формату +7.
  if (digits[0] === '8') {
    digits = `7${digits.slice(1)}`;
  } else if (digits[0] === '9') {
    digits = `7${digits}`;
  } else if (digits[0] !== '7') {
    digits = `7${digits}`;
  }

  digits = digits.slice(0, 11);

  let formatted = '+7';

  if (digits.length > 1) {
    formatted += ` (${digits.slice(1, 4)}`;
  }
  if (digits.length >= 4) {
    formatted += ')';
  }
  if (digits.length > 4) {
    formatted += ` ${digits.slice(4, 7)}`;
  }
  if (digits.length > 7) {
    formatted += `-${digits.slice(7, 9)}`;
  }
  if (digits.length > 9) {
    formatted += `-${digits.slice(9, 11)}`;
  }

  return formatted;
};

const handlePhoneInput = (event) => {
  formData.telInput = formatPhoneNumber(event.target.value);
};

const openMultiFilePicker = () => {
  if (multiFileInputRef.value) {
    multiFileInputRef.value.click();
  }
};

const getFileIconClass = (file) => {
  const type = file.type || '';
  const fileName = file.name.toLowerCase();

  if (type.includes('pdf') || fileName.endsWith('.pdf')) return 'fa-file-pdf';
  if (type.includes('word') || fileName.endsWith('.doc') || fileName.endsWith('.docx')) return 'fa-file-word';
  if (type.includes('excel') || fileName.endsWith('.xls') || fileName.endsWith('.xlsx') || fileName.endsWith('.csv')) return 'fa-file-excel';
  if (type.includes('zip') || fileName.endsWith('.zip') || fileName.endsWith('.rar') || fileName.endsWith('.7z')) return 'fa-file-archive';
  if (type.startsWith('image/')) return 'fa-file-image';
  if (type.startsWith('video/')) return 'fa-file-video';
  if (type.startsWith('audio/')) return 'fa-file-audio';
  if (type.startsWith('text/') || fileName.endsWith('.txt') || fileName.endsWith('.md')) return 'fa-file-alt';

  return 'fa-file';
};

const handleMultiFileSelect = (event) => {
  const files = Array.from(event.target.files || []);
  fileErrors.value = [];

  files.forEach(file => {
    const maxSize = 10 * 1024 * 1024;
    if (file.size > maxSize) {
      fileErrors.value.push(`Файл "${file.name}" превышает максимальный размер 10MB`);
      return;
    }

    const isDuplicate = selectedFiles.value.some(item =>
      item.file.name === file.name &&
      item.file.size === file.size &&
      item.file.lastModified === file.lastModified
    );

    if (isDuplicate) {
      fileErrors.value.push(`Файл "${file.name}" уже добавлен`);
      return;
    }

    selectedFiles.value.push({
      id: `${Date.now()}-${Math.random()}`,
      file
    });
  });

  event.target.value = '';
};

const removeSelectedFile = (index) => {
  selectedFiles.value.splice(index, 1);
};

const clearAllFiles = () => {
  selectedFiles.value = [];
  fileErrors.value = [];
  if (multiFileInputRef.value) {
    multiFileInputRef.value.value = '';
  }
};

// Методы для работы с галереей изображений
const handleImageSelect = (event) => {
  const files = Array.from(event.target.files);
  imageErrors.value = [];

  files.forEach(file => {
    // Проверка типа файла
    if (!file.type.startsWith('image/')) {
      imageErrors.value.push(`Файл "${file.name}" не является изображением`);
      return;
    }

    // Проверка размера файла (максимум 2MB)
    const maxSize = 2 * 1024 * 1024; // 2MB в байтах
    if (file.size > maxSize) {
      imageErrors.value.push(`Файл "${file.name}" превышает максимальный размер 2MB`);
      return;
    }

    // Проверка на дубликаты
    const isDuplicate = selectedImages.value.some(img => 
      img.file.name === file.name && img.file.size === file.size
    );
    if (isDuplicate) {
      imageErrors.value.push(`Файл "${file.name}" уже добавлен`);
      return;
    }

    // Создание preview для изображения
    const reader = new FileReader();
    reader.onload = (e) => {
      selectedImages.value.push({
        file: file,
        preview: e.target.result,
        id: Date.now() + Math.random() // Уникальный ID
      });
    };
    reader.readAsDataURL(file);
  });

  // Очищаем input для возможности повторного выбора того же файла
  event.target.value = '';
};

const removeSelectedImage = (index) => {
  selectedImages.value.splice(index, 1);
};

const clearAllImages = () => {
  selectedImages.value = [];
  imageErrors.value = [];
  if (imageInput.value) {
    imageInput.value.value = '';
  }
};

const previewAllImages = () => {
  if (selectedImages.value.length === 0) {
    alert('Нет изображений для предпросмотра');
    return;
  }
  
  // Создаем новое окно для предпросмотра всех изображений
  const previewWindow = window.open('', '_blank', 'width=800,height=600');
  let html = `
    <html>
      <head>
        <title>Предпросмотр изображений</title>
        <style>
          body { font-family: Arial, sans-serif; padding: 20px; margin: 0; background: #f5f5f5; }
          .header { text-align: center; margin-bottom: 20px; }
          .images-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
          .image-card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
          .image-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 4px; }
          .image-info { margin-top: 10px; font-size: 14px; color: #666; }
          .image-name { font-weight: bold; margin-bottom: 5px; word-break: break-all; }
        </style>
      </head>
      <body>
        <div class="header">
          <h2>Предпросмотр изображений (${selectedImages.value.length})</h2>
        </div>
        <div class="images-grid">
  `;

  selectedImages.value.forEach((image, index) => {
    html += `
      <div class="image-card">
        <img src="${image.preview}" alt="Image ${index + 1}" />
        <div class="image-info">
          <div class="image-name">${image.file.name}</div>
          <div>Размер: ${formatFileSize(image.file.size)}</div>
          <div>Тип: ${image.file.type}</div>
        </div>
      </div>
    `;
  });

  html += `
        </div>
      </body>
    </html>
  `;

  previewWindow.document.write(html);
  previewWindow.document.close();
};

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};
</script>
