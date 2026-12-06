<div class="container-fluid">
    <h2 class="mb-4"><i class="fas fa-edit me-2"></i>Edit Property</h2>

    <div class="card">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" name="name" value="<?php echo $property->name; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-control" name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category->category_name); ?>" 
                                        <?php echo $property->category == $category->category_name ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category->category_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            <a href="<?php echo base_url('admin/categories'); ?>" target="_blank">Manage Categories</a>
                        </small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City *</label>
                        <select class="form-control" name="city" id="citySelect" required>
                            <option value="">Select City</option>
                            <?php foreach($cities as $city): ?>
                                <option value="<?php echo $city->name; ?>" <?php echo $property->city == $city->name ? 'selected' : ''; ?>>
                                    <?php echo $city->name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            <a href="<?php echo base_url('admin/cities'); ?>" target="_blank">Manage Cities</a>
                        </small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location *</label>
                        <select class="form-control" name="location" id="locationSelect" required>
                            <option value="">Select Location</option>
                            <?php foreach($all_locations as $loc): ?>
                                <option value="<?php echo $loc->name; ?>" 
                                        data-city-name="<?php echo htmlspecialchars($loc->city_name); ?>"
                                        <?php echo $property->location == $loc->name ? 'selected' : ''; ?>>
                                    <?php echo $loc->name; ?> (<?php echo $loc->city_name; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            <a href="<?php echo base_url('admin/locations'); ?>" target="_blank">Manage Locations</a>
                        </small>
                    </div>
                </div>
                <script>
                    // Filter locations based on selected city
                    document.getElementById('citySelect').addEventListener('change', function() {
                        const selectedCity = this.value;
                        const locationSelect = document.getElementById('locationSelect');
                        const options = locationSelect.querySelectorAll('option');
                        
                        // Show all options first
                        options.forEach(option => {
                            if (option.value !== '') {
                                option.style.display = 'block';
                            }
                        });
                        
                        // Hide options that don't match selected city
                        if (selectedCity) {
                            options.forEach(option => {
                                if (option.value !== '' && option.dataset.cityName) {
                                    if (option.dataset.cityName !== selectedCity) {
                                        option.style.display = 'none';
                                    }
                                }
                            });
                        }
                    });
                </script>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price *</label>
                        <?php
                        // Get current price unit or default to rupees
                        $current_price_unit = isset($property->price_unit) ? $property->price_unit : 'rupees';
                        $display_price = $property->price;
                        
                        // Convert price from rupees to unit for display
                        if ($current_price_unit == 'lakhs') {
                            $display_price = $property->price / 100000;
                        } elseif ($current_price_unit == 'crores') {
                            $display_price = $property->price / 10000000;
                        }
                        ?>
                        <input type="number" step="0.01" class="form-control" name="price" id="priceInput" value="<?php echo number_format($display_price, 2, '.', ''); ?>" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Unit *</label>
                        <select class="form-control" name="price_unit" id="priceUnit" required>
                            <option value="rupees" <?php echo $current_price_unit == 'rupees' ? 'selected' : ''; ?>>Rupees</option>
                            <option value="lakhs" <?php echo $current_price_unit == 'lakhs' ? 'selected' : ''; ?>>Lakhs</option>
                            <option value="crores" <?php echo $current_price_unit == 'crores' ? 'selected' : ''; ?>>Crores</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="form-control-plaintext" id="priceDisplay" style="padding-top: 8px; color: #6c757d;">
                            <small>Price will be displayed in selected unit</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-control" name="type">
                            <option value="">Select Type</option>
                            <option value="house" <?php echo $property->type == 'house' ? 'selected' : ''; ?>>House</option>
                            <option value="apartment" <?php echo $property->type == 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                            <option value="villa" <?php echo $property->type == 'villa' ? 'selected' : ''; ?>>Villa</option>
                            <option value="condo" <?php echo $property->type == 'condo' ? 'selected' : ''; ?>>Condo</option>
                            <option value="land" <?php echo $property->type == 'land' ? 'selected' : ''; ?>>Land</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="5"><?php echo $property->description; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Video URL</label>
                    <input type="url" class="form-control" name="video" value="<?php echo $property->video; ?>" placeholder="https://youtube.com/...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    <?php if($property->main_image): ?>
                        <div class="mb-2">
                            <img src="<?php echo base_url($property->main_image); ?>" class="img-thumbnail" style="max-width: 300px;">
                            <p class="text-muted mt-1">Current main image</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="main_image" accept="image/*" id="mainImageInput">
                    <small class="text-muted">Upload new image to replace current main image</small>
                    <div id="mainImagePreview" class="mt-2"></div>
                </div>
                <script>
                    document.getElementById('mainImageInput').addEventListener('change', function(e) {
                        const preview = document.getElementById('mainImagePreview');
                        preview.innerHTML = '';
                        if (this.files && this.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.className = 'img-thumbnail';
                                img.style.maxWidth = '300px';
                                preview.appendChild(img);
                            };
                            reader.readAsDataURL(this.files[0]);
                        }
                    });
                </script>

                <div class="mb-3">
                    <label class="form-label">Gallery Images</label>
                    <?php 
                    $existing_gallery = array();
                    if($property->gallery) {
                        $existing_gallery = json_decode($property->gallery, true);
                    }
                    ?>
                    <?php if(!empty($existing_gallery)): ?>
                        <div class="mb-3 p-3 border rounded" id="existingGalleryContainer">
                            <h6>Current Gallery Images (<span id="galleryCount"><?php echo count($existing_gallery); ?></span> images):</h6>
                            <div class="d-flex flex-wrap gap-2" id="existingGalleryImages">
                                <?php foreach($existing_gallery as $index => $img): ?>
                                    <div class="position-relative gallery-item" data-image="<?php echo htmlspecialchars($img); ?>">
                                        <img src="<?php echo base_url($img); ?>" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                                        <input type="hidden" name="existing_gallery[]" value="<?php echo htmlspecialchars($img); ?>" class="gallery-input">
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-gallery-btn" style="width: 24px; height: 24px; padding: 0; line-height: 1; border-radius: 50%;" title="Remove image">
                                            <i class="fas fa-times" style="font-size: 12px;"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted d-block mt-2">Click the X button to remove images. Uploading new images will add to existing gallery.</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="gallery[]" multiple accept="image/*" id="galleryInput">
                    <small class="text-muted">Select new images to add to gallery (Hold Ctrl/Cmd to select multiple)</small>
                    <div id="galleryPreview" class="mt-3 d-flex flex-wrap gap-2"></div>
                </div>
                <script>
                    // Store file references with their preview data
                    let selectedFiles = [];
                    let filePreviewMap = new Map();
                    
                    document.getElementById('galleryInput').addEventListener('change', function(e) {
                        const preview = document.getElementById('galleryPreview');
                        preview.innerHTML = '';
                        selectedFiles = [];
                        filePreviewMap.clear();
                        
                        if (this.files) {
                            Array.from(this.files).forEach((file, index) => {
                                if (file.type.startsWith('image/')) {
                                    selectedFiles.push(file);
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        const fileId = 'file_' + Date.now() + '_' + index;
                                        filePreviewMap.set(fileId, file);
                                        
                                        const div = document.createElement('div');
                                        div.className = 'position-relative new-gallery-item';
                                        div.setAttribute('data-file-id', fileId);
                                        div.innerHTML = `
                                            <img src="${e.target.result}" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                                            <span class="badge bg-success position-absolute top-0 start-0 m-1">New</span>
                                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-new-gallery-btn" style="width: 24px; height: 24px; padding: 0; line-height: 1; border-radius: 50%;" title="Remove image">
                                                <i class="fas fa-times" style="font-size: 12px;"></i>
                                            </button>
                                        `;
                                        preview.appendChild(div);
                                    };
                                    reader.readAsDataURL(file);
                                }
                            });
                        }
                    });
                    
                    // Handle removal of newly selected images
                    document.addEventListener('click', function(e) {
                        if (e.target.closest('.remove-new-gallery-btn')) {
                            e.preventDefault();
                            const galleryItem = e.target.closest('.new-gallery-item');
                            if (galleryItem) {
                                const fileId = galleryItem.getAttribute('data-file-id');
                                
                                // Get file before removing from map
                                const fileToRemove = filePreviewMap.get(fileId);
                                
                                // Remove from filePreviewMap
                                filePreviewMap.delete(fileId);
                                
                                // Remove from selectedFiles
                                if (fileToRemove) {
                                    const index = selectedFiles.indexOf(fileToRemove);
                                    if (index > -1) {
                                        selectedFiles.splice(index, 1);
                                    }
                                }
                                
                                // Remove from DOM
                                galleryItem.remove();
                                
                                // Update file input using DataTransfer
                                try {
                                    const dt = new DataTransfer();
                                    selectedFiles.forEach(file => {
                                        dt.items.add(file);
                                    });
                                    document.getElementById('galleryInput').files = dt.files;
                                } catch(err) {
                                    // Fallback: clear and let user re-select if DataTransfer not supported
                                    console.log('DataTransfer not supported, please re-select files if needed');
                                }
                            }
                        }
                    });

                    // Handle removal of existing gallery images
                    document.addEventListener('click', function(e) {
                        if (e.target.closest('.remove-gallery-btn')) {
                            e.preventDefault();
                            const galleryItem = e.target.closest('.gallery-item');
                            if (galleryItem && confirm('Are you sure you want to remove this image from the gallery? The image file will be deleted permanently.')) {
                                // Remove the hidden input
                                const hiddenInput = galleryItem.querySelector('.gallery-input');
                                if (hiddenInput) {
                                    hiddenInput.remove();
                                }
                                
                                // Remove the gallery item from DOM
                                galleryItem.remove();
                                
                                // Update gallery count
                                const galleryCount = document.getElementById('galleryCount');
                                if (galleryCount) {
                                    const remainingItems = document.querySelectorAll('.gallery-item').length;
                                    galleryCount.textContent = remainingItems;
                                    
                                    // Handle when all images are removed
                                    const container = document.getElementById('existingGalleryContainer');
                                    if (remainingItems === 0) {
                                        // Remove any empty gallery inputs
                                        const emptyInputs = container.querySelectorAll('input[name="existing_gallery[]"]');
                                        emptyInputs.forEach(input => input.remove());
                                        
                                        // Hide container but keep it in DOM
                                        container.style.opacity = '0.5';
                                        const h6 = container.querySelector('h6');
                                        if (h6) {
                                            h6.textContent = 'All gallery images will be removed';
                                        }
                                    }
                                }
                            }
                        }
                    });
                </script>

                <div class="mb-3">
                    <label class="form-label">Location URL</label>
                    <input type="url" class="form-control" name="location_url" value="<?php echo isset($property->location_url) ? htmlspecialchars($property->location_url) : ''; ?>" placeholder="https://example.com/location">
                    <small class="text-muted">Enter the URL for the location (e.g., Google Maps link or location page)</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Floor Plan Image</label>
                    <?php if($property->floorplan): ?>
                        <div class="mb-2">
                            <img src="<?php echo base_url($property->floorplan); ?>" style="max-width: 200px;" class="img-thumbnail">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="floorplan" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nearby Places <small class="text-muted">(Optional)</small></label>
                    <div id="nearbyPlacesContainer">
                        <?php 
                        $nearby_places = array();
                        if($property->nearby) {
                            $nearby_places = json_decode($property->nearby, true);
                        }
                        ?>
                        <?php if(!empty($nearby_places)): ?>
                            <?php foreach($nearby_places as $index => $place): ?>
                                <div class="nearby-place-item mb-2 row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="nearby_title[]" value="<?php echo isset($place['title']) ? htmlspecialchars($place['title']) : ''; ?>" placeholder="Place name (e.g., School)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" step="0.1" class="form-control" name="nearby_distance[]" value="<?php echo isset($place['distance']) ? htmlspecialchars($place['distance']) : ''; ?>" placeholder="Distance in km" min="0">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-nearby">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm mt-2" id="addNearbyPlace">
                        <i class="fas fa-plus me-1"></i>Add Nearby Place
                    </button>
                    <small class="text-muted d-block mt-2">Example: School 2km, Hospital 1.5km (Optional field)</small>
                </div>
                <script>
                    document.getElementById('addNearbyPlace').addEventListener('click', function() {
                        const container = document.getElementById('nearbyPlacesContainer');
                        const newItem = document.createElement('div');
                        newItem.className = 'nearby-place-item mb-2 row';
                        newItem.innerHTML = `
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="nearby_title[]" placeholder="Place name (e.g., School)">
                            </div>
                            <div class="col-md-4">
                                <input type="number" step="0.1" class="form-control" name="nearby_distance[]" placeholder="Distance in km" min="0">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger btn-sm remove-nearby">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `;
                        container.appendChild(newItem);
                    });
                    
                    // Remove nearby place
                    document.addEventListener('click', function(e) {
                        if (e.target.closest('.remove-nearby')) {
                            const item = e.target.closest('.nearby-place-item');
                            item.remove();
                        }
                    });
                </script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const priceInput = document.getElementById('priceInput');
                        const priceUnit = document.getElementById('priceUnit');
                        const priceDisplay = document.getElementById('priceDisplay');
                        
                        function updatePriceDisplay() {
                            const price = parseFloat(priceInput.value) || 0;
                            const unit = priceUnit.value;
                            
                            if (price > 0) {
                                let displayText = '';
                                switch(unit) {
                                    case 'lakhs':
                                        displayText = `₹${price.toLocaleString('en-IN')} Lakhs (₹${(price * 100000).toLocaleString('en-IN')})`;
                                        break;
                                    case 'crores':
                                        displayText = `₹${price.toLocaleString('en-IN')} Crores (₹${(price * 10000000).toLocaleString('en-IN')})`;
                                        break;
                                    default:
                                        displayText = `₹${price.toLocaleString('en-IN')}`;
                                }
                                priceDisplay.innerHTML = '<small><strong>' + displayText + '</strong></small>';
                            } else {
                                priceDisplay.innerHTML = '<small>Price will be displayed in selected unit</small>';
                            }
                        }
                        
                        priceInput.addEventListener('input', updatePriceDisplay);
                        priceUnit.addEventListener('change', updatePriceDisplay);
                        
                        // Initial display
                        updatePriceDisplay();
                    });
                </script>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status">
                            <option value="active" <?php echo $property->status == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $property->status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_latest" value="1" id="isLatest" <?php echo (isset($property->is_latest) && $property->is_latest == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="isLatest">
                                <strong>Latest Property</strong>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" <?php echo (isset($property->is_featured) && $property->is_featured == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="isFeatured">
                                <strong>Featured Property</strong>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Property
                    </button>
                    <a href="<?php echo base_url('admin/properties'); ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

