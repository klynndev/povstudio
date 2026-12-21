FROM docker.io/flutter:3.22.0-stable AS builder

# Avoid prompts during package installation
ENV DEBIAN_FRONTEND=noninteractive

# Install dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    wget \
    xz-utils \
    zip \
    unzip \
    libc6-dev \
    libpq-dev \
    libgdk-pixbuf2.0-0 \
    librsvg2-0 \
    libwebp6 \
    libtiff5-dev \
    libpng-dev \
    libjpeg-dev \
    libicu-dev \
    libfontconfig1 \
    libxcb1 \
    libxkbcommon0 \
    && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /app

# Copy pubspec files first for caching
COPY pubspec.yaml pubspec.lock ./

# Get dependencies
RUN flutter pub get

# Copy the rest of the project
COPY lib /app/lib
COPY assets /app/assets
COPY web /app/web

# Build APK release
RUN flutter build apk --release --flavor production -t lib/main.dart

# Production stage - minimal image
FROM alpine:3.19

# Install minimal runtime dependencies
RUN apk add --no-cache \
    bash \
    su-exec \
    libstdc++ \
    ca-certificates

# Create app user
RUN addgroup -S appgroup && \
    adduser -S appuser -G appgroup

# Copy built APK from builder stage
COPY --from=builder /app/build/app/outputs/flutter-apk/app-release.apk /app/app-release.apk

# Set working directory
WORKDIR /app

# Expose port for web server (if needed)
EXPOSE 8080

# Default command - you can override this
CMD ["./app-release.apk"]