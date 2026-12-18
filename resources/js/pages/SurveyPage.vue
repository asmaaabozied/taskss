<template>
  <div class="min-h-[100dvh] w-full bg-[#040302] flex items-center justify-center sm:py-6 sm:px-4">
    <!-- Phone-size centered card on desktop, full viewport on mobile -->
    <main
      class="phone-card-shell relative w-full min-h-[100dvh] sm:min-h-[780px] sm:max-w-[400px] sm:rounded-[30px] sm:border sm:border-[#C8A24A]/35 flex flex-col overflow-hidden"
    >
      <!-- Hero Campus & Graduate Background Layer -->
      <div class="pointer-events-none absolute inset-x-0 top-0 h-[360px] overflow-hidden z-0">
        <img
          src="/images/hero-campus-gold.png"
          alt=""
          class="w-full h-full object-cover object-top opacity-85 scale-[1.03]"
        />
        <!-- Smooth gradient mask fading hero into obsidian black -->
        <div
          class="absolute inset-0 bg-gradient-to-b from-[#090807]/35 via-[#090807]/30 to-[#090807]"
        ></div>
        <div
          class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-[#090807] via-[#090807]/90 to-transparent"
        ></div>
      </div>

      <!-- Subtle radial ambient gold glow behind content -->
      <div
        class="pointer-events-none absolute top-[18%] left-1/2 -translate-x-1/2 w-[320px] h-[220px] rounded-full bg-[#D4AF37]/10 blur-[70px] z-0"
      ></div>

      <!-- LOADING SURVEY FROM API -->
      <div
        v-if="loadingSurvey"
        class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 text-center"
      >
        <BrandHeader />
        <div class="mt-8 w-12 h-12 rounded-full border-2 border-[#C8A24A]/25 border-t-[#F3D58D] animate-spin"></div>
        <p class="mt-4 text-sm text-[#D8C59B]">جاري تحميل الاستبيان...</p>
      </div>

      <!-- FETCH ERROR -->
      <div
        v-else-if="loadError"
        class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 text-center"
      >
        <BrandHeader compact />
        <p class="mt-6 text-base font-bold text-red-300">{{ loadError }}</p>
        <button
          type="button"
          class="gold-cta-btn mt-5 w-full py-3.5 rounded-xl font-extrabold text-base cursor-pointer"
          @click="fetchSurvey"
        >
          إعادة المحاولة
        </button>
      </div>

      <!-- SCREEN 0: START SCREEN -->
      <Transition name="fade-slide" mode="out-in" v-else>
        <section
          v-if="screen === 'start'"
          key="start"
          class="relative z-10 flex-1 flex flex-col justify-between"
        >
          <div class="flex-1 flex flex-col items-center justify-center px-7 pt-6 pb-4 text-center">
            <BrandHeader />

            <h1 class="mt-5 text-[25px] leading-[1.4] font-extrabold text-white drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
              {{ survey.title }}
            </h1>
            <p class="mt-2.5 text-[15px] font-medium text-[#D9C79E]">
              {{ survey.subtitle }}
            </p>

            <button
              type="button"
              class="gold-cta-btn mt-7 w-full py-3.5 rounded-xl font-extrabold text-[17px] cursor-pointer"
              @click="startSurvey"
            >
              ابدأ الاستبيان
            </button>
          </div>

          <JordanFooterWave />
        </section>

        <!-- SCREENS 1..8: QUESTIONS -->
        <section
          v-else-if="screen === 'question' && currentQuestion"
          :key="'q-' + currentQuestion.id"
          class="relative z-10 flex-1 flex flex-col justify-between px-4 sm:px-5 pt-3 pb-4"
        >
          <div class="shrink-0">
            <!-- Top Navigation & Progress Bar (LTR layout to match screenshot: ← on left, 1/8 + gold progress bar) -->
            <div dir="ltr" class="flex items-center justify-between gap-3 mb-1">
              <button
                type="button"
                aria-label="العودة"
                class="w-8 h-8 rounded-full flex items-center justify-center text-[#F3D58D] hover:bg-[#D4AF37]/15 active:scale-95 transition cursor-pointer"
                @click="goBack"
              >
                <ArrowLeft class="w-5 h-5" />
              </button>

              <div class="flex-1 flex items-center justify-center gap-3 pr-2">
                <span class="text-xs font-bold tracking-wider text-[#F3D58D] tabular-nums">
                  {{ currentIndex + 1 }}/{{ totalQuestions }}
                </span>
                <div class="w-28 h-1.5 rounded-full bg-[#2A2216] overflow-hidden border border-[#C8A24A]/20">
                  <div
                    class="h-full rounded-full bg-gradient-to-r from-[#C89B3C] via-[#F3D58D] to-[#FFF0BE] transition-all duration-300"
                    :style="{ width: progressPercent + '%' }"
                  ></div>
                </div>
              </div>

              <div class="w-8"></div>
            </div>

            <!-- Compact Brand Header -->
            <BrandHeader compact />
          </div>

          <!-- Question & Options / Textarea -->
          <div class="flex-1 flex flex-col justify-center mt-1 min-h-0">
            <h2 class="text-[17px] sm:text-[18px] font-bold text-white text-center leading-snug px-1 mb-3 drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]">
              {{ currentQuestion.text }}
            </h2>

            <!-- Single-Choice Options (Q1 - Q7) -->
            <div
              v-if="currentQuestion.type === 'single_choice'"
              class="flex flex-col gap-2"
              role="radiogroup"
              :aria-label="currentQuestion.text"
            >
              <button
                v-for="opt in currentQuestion.options"
                :key="opt.id"
                type="button"
                role="radio"
                :aria-checked="selectedOptionId(currentQuestion.id) === opt.id"
                class="option-pill relative w-full py-2.5 px-3.5 rounded-xl flex items-center justify-start gap-3 cursor-pointer text-right"
                :class="{
                  'option-pill-selected': selectedOptionId(currentQuestion.id) === opt.id,
                }"
                @click="selectOption(currentQuestion.id, opt.id)"
              >
                <!-- Radio Circle on the Right (first flex child in RTL) -->
                <span
                  class="w-[18px] h-[18px] rounded-full border-2 flex items-center justify-center shrink-0 transition-all"
                  :class="
                    selectedOptionId(currentQuestion.id) === opt.id
                      ? 'border-[#F5DA93] bg-[#F5DA93]/15'
                      : 'border-[#C8A24A]/85'
                  "
                >
                  <span
                    v-if="selectedOptionId(currentQuestion.id) === opt.id"
                    class="w-2.5 h-2.5 rounded-full bg-[#F5DA93] shadow-[0_0_8px_#F5DA93]"
                  ></span>
                </span>

                <!-- Right-Aligned Option Label next to the radio circle -->
                <span
                  class="flex-1 text-right text-[14.5px] sm:text-[15px] font-semibold leading-snug"
                  :class="
                    selectedOptionId(currentQuestion.id) === opt.id
                      ? 'text-[#FFF4D2]'
                      : 'text-white/95'
                  "
                >
                  {{ opt.label }}
                </span>
              </button>
            </div>

            <!-- Free Text Input (Q8) -->
            <div v-else class="flex flex-col">
              <textarea
                v-model="answers[currentQuestion.id].text_answer"
                rows="4"
                maxlength="2000"
                placeholder="اكتب ملاحظاتك هنا..."
                class="w-full rounded-xl bg-[#0E0C0A]/88 border border-[#B08A3F]/80 focus:border-[#F5DA93] focus:outline-none focus:ring-2 focus:ring-[#E5BE67]/25 px-4 py-3 text-[15px] text-white placeholder-[#8D7D5E] leading-relaxed resize-none transition"
              ></textarea>
              <div class="mt-1.5 flex items-center justify-between text-xs text-[#9C8B68]">
                <span>اختياري — يسعدنا سماع اقتراحاتك</span>
                <span class="tabular-nums">
                  {{ (answers[currentQuestion.id]?.text_answer || '').length }} / 2000
                </span>
              </div>
            </div>

            <!-- Validation / API Error Message -->
            <p
              v-if="stepError"
              class="mt-2.5 text-center text-xs font-semibold text-amber-300 bg-amber-950/50 border border-amber-500/35 rounded-lg py-1.5 px-3"
            >
              {{ stepError }}
            </p>
          </div>

          <!-- Bottom Primary Action Button -->
          <div class="pt-3 shrink-0">
            <button
              v-if="!isLastQuestion"
              type="button"
              :disabled="!canProceed"
              class="gold-cta-btn w-full py-3 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="goNext"
            >
              التالي
            </button>
            <button
              v-else
              type="button"
              class="gold-cta-btn w-full py-3 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="submitSurvey"
            >
              إرسال
            </button>
          </div>
        </section>

        <!-- ANALYZING DATA LOADING SCREEN -->
        <section
          v-else-if="screen === 'analyzing'"
          key="analyzing"
          class="relative z-10 flex-1 flex flex-col justify-between"
        >
          <div class="flex-1 flex flex-col items-center justify-center px-8 pt-6 pb-4 text-center">
            <BrandHeader compact />

            <!-- Golden circular spinner ring matching screenshot -->
            <div class="mt-7 relative w-20 h-20 flex items-center justify-center">
              <div class="absolute inset-0 rounded-full border-[4px] border-[#3A2D18]"></div>
              <div
                class="absolute inset-0 rounded-full border-[4px] border-transparent border-t-[#F5DA93] border-r-[#C89B3C] animate-spin"
                style="animation-duration: 1.05s"
              ></div>
              <div class="w-10 h-10 rounded-full bg-[#D4AF37]/10 blur-md"></div>
            </div>

            <h2 class="mt-6 text-[22px] font-extrabold text-white">
              جاري تحليل البيانات...
            </h2>
            <p class="mt-2 text-sm text-[#D6C296]">
              يرجى الانتظار لحظة
            </p>

            <!-- Animated Golden Progress Bar -->
            <div class="mt-7 w-full max-w-[260px] h-1.5 rounded-full bg-[#241D13] overflow-hidden border border-[#C8A24A]/20">
              <div
                class="h-full rounded-full bg-gradient-to-l from-[#FFF0BE] via-[#E5BE67] to-[#B8862D] transition-all duration-300"
                :style="{ width: analyzeProgress + '%' }"
              ></div>
            </div>
          </div>

          <JordanFooterWave />
        </section>

        <!-- THANK YOU / SUCCESS SCREEN -->
        <section
          v-else-if="screen === 'thankyou'"
          key="thankyou"
          class="relative z-10 flex-1 flex flex-col justify-between"
        >
          <div class="flex-1 flex flex-col items-center justify-center px-7 pt-5 pb-4 text-center">
            <BrandHeader compact />

            <!-- Golden Checkmark Circle Icon -->
            <div
              class="mt-6 w-20 h-20 rounded-full border-[3px] border-[#E8C56E] bg-[#D4AF37]/10 flex items-center justify-center shadow-[0_0_32px_rgba(229,190,103,0.28)]"
            >
              <Check class="w-10 h-10 text-[#F5DA93]" :stroke-width="2.75" />
            </div>

            <h2 class="mt-5 text-[28px] font-extrabold text-white">
              شكراً لك!
            </h2>
            <p class="mt-2 text-[15px] leading-relaxed text-[#DFCFA8] max-w-[280px]">
              تم استلام إجاباتك بنجاح ونقدر مشاركتك معنا
            </p>

            <div
              class="mt-3.5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#1C160C] border border-[#C8A24A]/35 text-xs text-[#E8C56E]"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              <span>تم حفظ إجاباتك في النظام</span>
            </div>

            <button
              type="button"
              class="gold-cta-btn mt-7 w-full py-3.5 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="resetToStart"
            >
              العودة إلى الرئيسية
            </button>
          </div>

          <JordanFooterWave />
        </section>
      </Transition>
    </main>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { ArrowLeft, Check } from 'lucide-vue-next';
import BrandHeader from '../components/BrandHeader.vue';
import JordanFooterWave from '../components/JordanFooterWave.vue';

const loadingSurvey = ref(true);
const loadError = ref('');
const survey = ref(null);

// 'start' | 'question' | 'analyzing' | 'thankyou'
const screen = ref('start');
const currentIndex = ref(0);
const stepError = ref('');
const analyzeProgress = ref(15);

// Answers map keyed by question.id -> { option_id: number|null, text_answer: string }
const answers = reactive({});

const totalQuestions = computed(() => survey.value?.questions?.length || 0);
const currentQuestion = computed(() => survey.value?.questions?.[currentIndex.value] || null);
const isLastQuestion = computed(() => currentIndex.value === totalQuestions.value - 1);
const canProceed = computed(() => {
  const q = currentQuestion.value;
  if (!q) return false;
  if (q.type === 'single_choice' && q.is_required) {
    return Boolean(answers[q.id]?.option_id);
  }
  return true;
});
const progressPercent = computed(() => {
  if (!totalQuestions.value) return 0;
  return Math.round(((currentIndex.value + 1) / totalQuestions.value) * 100);
});

function initAnswers(questions) {
  for (const q of questions) {
    answers[q.id] = {
      option_id: null,
      text_answer: '',
    };
  }
}

async function fetchSurvey() {
  loadingSurvey.value = true;
  loadError.value = '';
  try {
    const res = await fetch('/v1/survey', {
      headers: { Accept: 'application/json' },
    });
    if (!res.ok) {
      throw new Error('تعذر تحميل الاستبيان من الخادم.');
    }
    const data = await res.json();
    survey.value = data;
    initAnswers(data.questions || []);
  } catch (err) {
    loadError.value = err?.message || 'حدث خطأ أثناء تحميل الاستبيان.';
  } finally {
    loadingSurvey.value = false;
  }
}

function startSurvey() {
  stepError.value = '';
  currentIndex.value = 0;
  screen.value = 'question';
}

function selectedOptionId(questionId) {
  return answers[questionId]?.option_id ?? null;
}

function selectOption(questionId, optionId) {
  if (!answers[questionId]) {
    answers[questionId] = { option_id: null, text_answer: '' };
  }
  answers[questionId].option_id = optionId;
  stepError.value = '';
}

function goBack() {
  stepError.value = '';
  if (currentIndex.value === 0) {
    screen.value = 'start';
  } else {
    currentIndex.value -= 1;
  }
}

function goNext() {
  const q = currentQuestion.value;
  if (!q) return;

  if (q.type === 'single_choice' && q.is_required && !answers[q.id]?.option_id) {
    stepError.value = 'يرجى اختيار إحدى الإجابات للمتابعة.';
    return;
  }

  stepError.value = '';
  if (currentIndex.value < totalQuestions.value - 1) {
    currentIndex.value += 1;
  }
}

async function submitSurvey() {
  stepError.value = '';

  // Client-side validation check across all required questions
  for (let i = 0; i < survey.value.questions.length; i++) {
    const q = survey.value.questions[i];
    const ans = answers[q.id];
    if (q.type === 'single_choice' && q.is_required && !ans?.option_id) {
      currentIndex.value = i;
      stepError.value = 'يرجى الإجابة على هذا السؤال قبل الإرسال.';
      return;
    }
  }

  // Transition to Analyzing screen
  screen.value = 'analyzing';
  analyzeProgress.value = 18;

  const progressTimer = setInterval(() => {
    if (analyzeProgress.value < 90) {
      analyzeProgress.value = Math.min(90, analyzeProgress.value + 14);
    }
  }, 240);

  const payload = {
    survey_id: survey.value.id,
    answers: survey.value.questions.map((q) => ({
      question_id: q.id,
      option_id: q.type === 'single_choice' ? answers[q.id]?.option_id ?? null : null,
      text_answer: q.type === 'text' ? (answers[q.id]?.text_answer || '').trim() || null : null,
    })),
  };

  try {
    const startedAt = Date.now();
    const res = await fetch('/v1/responses', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
      const firstValidationErr = data?.errors
        ? Object.values(data.errors).flat()[0]
        : null;
      throw new Error(firstValidationErr || data?.message || 'تعذر حفظ الإجابات. يرجى المحاولة مجدداً.');
    }

    // Keep the analyzing screen visible briefly for smooth UX
    const elapsed = Date.now() - startedAt;
    const minDelay = 1400;
    if (elapsed < minDelay) {
      await new Promise((r) => setTimeout(r, minDelay - elapsed));
    }

    analyzeProgress.value = 100;
    clearInterval(progressTimer);
    await new Promise((r) => setTimeout(r, 220));
    screen.value = 'thankyou';
  } catch (err) {
    clearInterval(progressTimer);
    screen.value = 'question';
    currentIndex.value = totalQuestions.value - 1;
    stepError.value = err?.message || 'حدث خطأ أثناء إرسال الإجابات.';
  }
}

function resetToStart() {
  if (survey.value?.questions) {
    initAnswers(survey.value.questions);
  }
  currentIndex.value = 0;
  stepError.value = '';
  screen.value = 'start';
}

onMounted(fetchSurvey);
</script>
