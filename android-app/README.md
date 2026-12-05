# Hammad Graphic Android App

This is a separate Android WebView app project. It does not modify the PHP/MySQL website or its database.

- App name: Hammad Graphic
- Package: `com.hammadgraphic.app`
- Website: `https://hammadgraphic786com.free.je/`
- Minimum Android: 6.0 (API 23)
- Build target: Android 15 (API 35), compatible with Android 13

## Build an APK automatically

The GitHub Actions workflow at `.github/workflows/android-apk.yml` builds a debug APK when changes are pushed to the `android-app-build` branch, or when manually run.

1. Open the repository's **Actions** tab.
2. Select **Build Hammad Graphic Android APK**.
3. If needed, choose **Run workflow** and select `android-app-build`.
4. Wait for the run to finish with a green check.
5. Open the run and download the `Hammad-Graphic-Android-APK` artifact.
6. Extract the ZIP to get `app-debug.apk`, then transfer it to the Redmi A2 Plus and install it.

The APK is a test/debug build, not a Play Store release. Android may ask you to allow installation from the browser or file manager used to open the APK.

## App behavior

- Loads the existing HTTPS website in an Android WebView.
- Keeps PHP, MySQL, authentication, orders and admin data on the existing server.
- Supports JavaScript, cookies, local storage and HTML file selection.
- Opens telephone, email, WhatsApp and other external links in suitable Android apps.
- Supports downloads through Android Download Manager.
- Uses the existing Hammad Graphic blue/purple H mark for its launcher icon and splash screen.

The website itself is not copied into the APK. An internet connection is required.
