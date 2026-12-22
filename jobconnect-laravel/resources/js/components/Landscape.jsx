// Relief en couches, avec une lisière déterministe pour garder le même dessin à chaque rendu.
function Forest({ x, y, slope, size, count, color }) {
    return (
        <g fill={color}>
            {Array.from({ length: count }, (_, i) => {
                const scale = size * (0.7 + 0.35 * Math.sin(i * 83))
                return (
                    <use
                        key={i}
                        href="#pine"
                        transform={`translate(${x + i * size * 12} ${y + i * size * 12 * slope}) scale(${scale})`}
                    />
                )
            })}
        </g>
    )
}

export default function Landscape() {
    return (
        <svg aria-hidden="true" className="landscape" viewBox="0 0 900 600" preserveAspectRatio="none">
            <defs>
                {[
                    ['sky', '#dddfff', '#fff1e4'],
                    ['far', '#b0a6f8', '#f7e6fa'],
                    ['peak', '#6c63de', '#c9bdfa'],
                    ['ridge', '#5a55d0', '#9891f7'],
                    ['hill', '#3c3ba1', '#6963dd'],
                    ['near', '#272667', '#4442b2'],
                ].map(([id, top, bottom]) => (
                    <linearGradient key={id} id={id} x2="0" y2="1">
                        <stop stopColor={top} />
                        <stop offset="1" stopColor={bottom} />
                    </linearGradient>
                ))}
                <radialGradient id="halo">
                    <stop stopColor="#ffe4b8" />
                    <stop offset="1" stopColor="#ffdbc7" stopOpacity="0" />
                </radialGradient>
                <path
                    id="pine"
                    d="M0 0v-14l-17 2 10-16-7 2 10-17-6 2 8-15-4 1 6-22 7 23-5-2 9 16-7-3 11 18-8-3 11 17-16-3V0Z"
                />
            </defs>
            <path fill="url(#sky)" d="M0 0H900V600H0Z" />
            <circle cx="514" cy="247" r="248" fill="url(#halo)" />
            <circle cx="514" cy="247" r="113" fill="#fffbee" />
            <g fill="white" opacity=".62">
                <path d="M137 169q28-9 79-9 51-46 100 0 51 1 74 9ZM635 114q19-7 44-7 45-38 82 0 53 2 76 7ZM284 235q48-12 93-9 22-25 53 0l80 9Z" />
            </g>
            <path
                fill="url(#far)"
                d="M0 300L218 207 264 240 298 223 391 285 427 259 475 298 535 253 610 292 786 178 860 249 900 210V600H0Z"
            />
            <path
                fill="url(#peak)"
                d="M0 402L291 295 376 346 496 295 535 279 554 252 587 237 631 184 660 199 680 229 729 254 756 289 806 304 900 366V600H0Z"
            />
            <path
                fill="#f8dcec"
                d="M376 346L496 295 535 279 554 252 587 237 631 184 615 230 585 246 564 283 506 307 443 354Z"
            />
            <path
                fill="#fff8f3"
                d="M555 252L587 237 631 184 660 199 680 229 647 213 640 223 629 203 610 231 601 229 591 243Z"
            />
            <path
                fill="#5953be"
                opacity=".55"
                d="M631 184L640 223 682 270 656 258 706 327 817 316 756 289 729 254 680 229 647 213Z"
            />
            <path stroke="#353371" strokeWidth="3" d="M631 186V118" />
            <path fill="#5945ec" d="M631 118c26-16 44 16 78-3l-12 19 12 9c-31 19-52-12-78 3Z" />
            <g fill="none" stroke="#514b88" strokeLinecap="round" strokeWidth="2.6">
                <path d="M411 124q10 0 15 7 5-11 18-13M361 148q8 0 12 5 4-8 13-9M474 97q6 0 9 4 4-7 12-8" />
            </g>
            <path fill="url(#ridge)" d="M0 357Q160 257 342 353T630 358L900 246V600H0Z" />
            <path fill="#b8acf6" d="M0 308Q190 273 341 353T580 379Q486 443 298 376T0 410Z" />
            <Forest x={645} y={366} slope={-0.37} size={0.54} count={42} color="#514bb9" />
            <path fill="url(#hill)" d="M0 402Q143 338 299 415T625 371L900 265V600H0Z" />
            <path fill="#aba3fc" d="M100 600Q372 440 558 426T900 334V600Z" />
            <path
                fill="#ffdfc8"
                d="M278 600Q342 531 545 500T562 457Q411 444 691 411Q480 442 583 450Q802 471 591 512T434 600Z"
            />
            <Forest x={674} y={474} slope={-0.4} size={1.1} count={22} color="#383594" />
            <path fill="url(#near)" d="M433 600Q565 508 681 463L900 371V600ZM0 456Q230 444 337 600H0Z" />
            <Forest x={745} y={527} slope={-0.46} size={2.2} count={8} color="#242259" />
            <path fill="#242259" d="M545 600Q774 484 900 434V600Z" />
        </svg>
    )
}
