# Student Images Folder

This folder is for storing student photos.

## How to Add Student Images:

1. **Naming Convention:**
   - Use student ID or roll number as filename
   - Example: `student_1.jpg`, `roll_10A-01.jpg`, or `123.jpg`
   - Supported formats: JPG, JPEG, PNG

2. **File Structure:**
   ```
   assets/images/students/
   ├── student_1.jpg
   ├── student_2.jpg
   ├── roll_10A-01.jpg
   └── ...
   ```

3. **Alternative - By User ID:**
   - Name files using user_id from database
   - Example: `user_1.jpg`, `user_2.jpg`

4. **Image Requirements:**
   - Recommended size: 200x200px or larger (square)
   - Format: JPG, JPEG, or PNG
   - File size: Keep under 500KB for best performance

## Automatic Detection:

The system will automatically:
- Check for images named by student ID or roll number
- Fallback to generated avatars if no image found
- Display student photos in class galleries

## Tips:

- Use consistent naming (either by ID or roll number)
- Keep images optimized for web
- Use square images for best display

