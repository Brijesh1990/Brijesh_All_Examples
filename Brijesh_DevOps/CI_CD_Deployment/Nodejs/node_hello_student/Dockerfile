# Step 1: Use official Node.js image
FROM node:18

# Step 2: Set working directory
WORKDIR /app

# Step 3: Copy package.json first (helps Docker cache npm install)
COPY package.json ./

# Step 4: Install dependencies
RUN npm install --production

# Step 5: Copy application source
COPY app.js ./

# Step 6: Expose port
EXPOSE 3000

# Step 7: Default command to run the app
CMD ["npm", "start"]
