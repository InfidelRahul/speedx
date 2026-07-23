/**
 * SEO Schema Helper for Frontend
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * Inject dynamic FAQ Schema if FAQ blocks are detected
     */
    function injectFAQSchema() {
        const faqBlocks = document.querySelectorAll('.wp-block-speedx-faq, .speedx-faq-item');
        
        if (faqBlocks.length === 0) return;

        const questions = [];
        
        faqBlocks.forEach(block => {
            const questionEl = block.querySelector('.faq-question, h3');
            const answerEl = block.querySelector('.faq-answer, .faq-content');
            
            if (questionEl && answerEl) {
                questions.push({
                    "@type": "Question",
                    "name": questionEl.textContent.trim(),
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": answerEl.innerHTML.trim()
                    }
                });
            }
        });

        if (questions.length > 0) {
            const schema = {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": questions
            };

            const script = document.createElement('script');
            script.type = 'application/ld+json';
            script.text = JSON.stringify(schema);
            document.head.appendChild(script);
        }
    }

    /**
     * Inject HowTo Schema if detected
     */
    function injectHowToSchema() {
        const howToBlock = document.querySelector('.wp-block-speedx-howto, .speedx-howto');
        
        if (!howToBlock) return;

        const steps = [];
        const stepElements = howToBlock.querySelectorAll('.howto-step');

        stepElements.forEach((step, index) => {
            const textEl = step.querySelector('.step-text, p');
            const imgEl = step.querySelector('img');
            
            const stepData = {
                "@type": "HowToStep",
                "position": index + 1,
                "text": textEl ? textEl.textContent.trim() : ''
            };

            if (imgEl) {
                stepData.image = imgEl.src;
            }

            steps.push(stepData);
        });

        if (steps.length > 0) {
            const titleEl = howToBlock.querySelector('.howto-title, h2');
            
            const schema = {
                "@context": "https://schema.org",
                "@type": "HowTo",
                "name": titleEl ? titleEl.textContent.trim() : '',
                "step": steps
            };

            const script = document.createElement('script');
            script.type = 'application/ld+json';
            script.text = JSON.stringify(schema);
            document.head.appendChild(script);
        }
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            injectFAQSchema();
            injectHowToSchema();
        });
    } else {
        injectFAQSchema();
        injectHowToSchema();
    }
})();
