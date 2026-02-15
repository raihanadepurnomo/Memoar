from playwright.sync_api import sync_playwright

def verify_aria_labels():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        page = browser.new_page()

        # Navigate to index.php
        try:
            page.goto("http://localhost:8000/index.php")
        except Exception as e:
            print(f"Error navigating to index.php: {e}")
            return

        print("Navigated to index.php")

        # Verify Testimonial Swiper Buttons
        prev_testimonial = page.locator('button[aria-label="Previous testimonial"]')
        next_testimonial = page.locator('button[aria-label="Next testimonial"]')

        if prev_testimonial.count() > 0:
            print("✅ Verified: Previous testimonial button has aria-label")
        else:
            print("❌ Failed: Previous testimonial button missing aria-label")

        if next_testimonial.count() > 0:
            print("✅ Verified: Next testimonial button has aria-label")
        else:
            print("❌ Failed: Next testimonial button missing aria-label")

        # Verify Video Play Button
        play_btn = page.locator('a[aria-label="Play video"]')
        if play_btn.count() > 0:
            print("✅ Verified: Play video button has aria-label")
        else:
            print("❌ Failed: Play video button missing aria-label")

        # Verify Product Carousel Buttons
        prev_product = page.locator('button[aria-label="Previous products"]')
        next_product = page.locator('button[aria-label="Next products"]')

        if prev_product.count() > 0:
            print("✅ Verified: Previous products button has aria-label")
        else:
            print("❌ Failed: Previous products button missing aria-label")

        if next_product.count() > 0:
            print("✅ Verified: Next products button has aria-label")
        else:
            print("❌ Failed: Next products button missing aria-label")

        # Verify Footer Instagram Link
        instagram_link = page.locator('a[aria-label="Follow us on Instagram"]')
        if instagram_link.count() > 0:
            print("✅ Verified: Instagram link in footer has aria-label")
        else:
            print("❌ Failed: Instagram link in footer missing aria-label")

        page.screenshot(path="verification_screenshot.png")
        print("Screenshot saved to verification_screenshot.png")

        browser.close()

if __name__ == "__main__":
    verify_aria_labels()
