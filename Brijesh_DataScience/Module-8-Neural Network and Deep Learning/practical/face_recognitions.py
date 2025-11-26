import face_recognition

# --- 1. Load Known Faces and Encode Them ---
# Load a picture of the person we know
known_image = face_recognition.load_image_file("known_person.jpg")
# Get the 128-dimension face encoding
known_face_encoding = face_recognition.face_encodings(known_image)[0]

# Create a list of known face encodings and their names
known_face_encodings = [known_face_encoding]
known_face_names = ["Barack Obama"]

# --- 2. Load the Unknown Face and Compare ---
# Load a picture to see if the face is in it
unknown_image = face_recognition.load_image_file("unknown_face.jpg")
unknown_face_encoding = face_recognition.face_encodings(unknown_image)[0]

# Compare the unknown face to the known faces
results = face_recognition.compare_faces(
    known_face_encodings, 
    unknown_face_encoding, 
    tolerance=0.6 # Adjust tolerance (lower is stricter)
)

# Print the result
if results[0]:
    print("MATCH FOUND: This is a picture of", known_face_names[0])
else:
    print("NO MATCH FOUND: Unknown person.")