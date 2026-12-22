%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%
% GU|CS Seminar/Project Report Class (Compatible with Overleaf Report.tex)
% Implements [progress] mode, declaration blocks, and preamble helpers.
%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%%
\NeedsTeXFormat{LaTeX2e}
\ProvidesClass{csreport}[2026/12/22 Gauhati University CS Report Class]

\newif\if@progressmode
\@progressmodefalse
\DeclareOption{progress}{\@progressmodetrue}
\DeclareOption*{\PassOptionsToClass{\CurrentOption}{article}}
\ProcessOptions\relax

\LoadClass[12pt,a4paper]{article}

\RequirePackage[utf8]{inputenc}
\RequirePackage[T1]{fontenc}
\RequirePackage[margin=1in]{geometry}
\RequirePackage{graphicx}
\RequirePackage{setspace}
\RequirePackage{fancyhdr}
\RequirePackage{titlesec}
\RequirePackage{float}
\RequirePackage{tikz}
\RequirePackage[hidelinks]{hyperref}

\onehalfspacing
\setlength{\headheight}{15pt}
\emergencystretch=1.5em

% Metadata macros
\newcommand{\@authordesignation}{}
\newcommand{\authordesignation}[1]{\renewcommand{\@authordesignation}{#1}}

\newcommand{\@supervisor}{}
\newcommand{\supervisor}[1]{\renewcommand{\@supervisor}{#1}}

\newcommand{\@supervisordesignation}{}
\newcommand{\supervisordesignation}[1]{\renewcommand{\@supervisordesignation}{#1}}

\renewcommand{\maketitle}{%
  \hypersetup{pageanchor=false}%
  \if@progressmode
    \clearpage
    \thispagestyle{empty}
    \begin{center}
      {\large \textsc{Department of Computer Science}} \\[0.25em]
      {\Large \textsc{Gauhati University}} \\[0.9em]

      \IfFileExists{./Assets/gu_logo.jpg}{%
        \includegraphics[width=0.14\textwidth]{gu_logo.jpg} \\[0.8em]%
      }{%
        \IfFileExists{gu_logo.jpg}{%
          \includegraphics[width=0.14\textwidth]{gu_logo.jpg} \\[0.8em]%
        }{\vspace{1.5em}}%
      }

      {\large Report of Seminar \# 2} \\[0.2em]
      {\small \textit{3rd Semester Progress Update (Part 2 of 3)}} \\[0.75em]

      \hrule height 1.0pt
      \vspace{0.45em}
      {\LARGE \textbf{\@title}}
      \vspace{0.40em}
      \hrule height 1.0pt

      \vspace{1.1em}

      {\large \textbf{\@author}} \\[0.25em]
      {\normalsize \textbf{\@authordesignation}} \\[0.15em]
      {\small 3rd Semester, M.Sc.\ Computer Science \quad|\quad \@date}
    \end{center}
    \vspace{0.9em}
  \else
    \begin{titlepage}
      \begin{center}
        {\large \textsc{Department of Computer Science}} \\[0.4em]
        {\Large \textsc{Gauhati University}} \\[1.5em]

        \IfFileExists{./Assets/gu_logo.jpg}{%
          \includegraphics[width=0.22\textwidth]{gu_logo.jpg} \\[1.4em]%
        }{%
          \IfFileExists{gu_logo.jpg}{%
            \includegraphics[width=0.22\textwidth]{gu_logo.jpg} \\[1.4em]%
          }{\vspace{2.5em}}%
        }

        {\large Project Report} \\[1.2em]

        \hrule height 0.8pt
        \vspace{0.55em}
        {\LARGE \textbf{\@title}}
        \vspace{0.45em}
        \hrule height 0.8pt

        \vspace{2.2em}

        {\large \textbf{\@author}} \\[0.35em]
        {\normalsize \textbf{Roll No: \@authordesignation}} \\[0.25em]
        {\normalsize \textbf{3rd Semester, M.Sc.\ Computer Science}} \\[1.8em]

        \ifx\@supervisor\empty\else
          {\normalsize \textit{Under the Supervision of}} \\[0.4em]
          {\large \textbf{\@supervisor}} \\[0.2em]
          {\small \@supervisordesignation} \\
        \fi
        \vfill
        {\small \@date}
      \end{center}
    \end{titlepage}
  \fi
}

\newcommand{\declarationByGuide}{%
  \if@progressmode
    \hrule
    \vspace{0.55em}
    \begin{center}
      {\normalsize \textbf{Declaration by Supervisor}}
    \end{center}
    \vspace{0.35em}
    {\noindent\small
    Progress of \textbf{\@author} (Roll No: \textbf{\@authordesignation}) in the project titled \emph{\@title} is satisfactory / unsatisfactory.
    \vspace{2.1em}
    \begin{flushright}
      (\@supervisor) \\
      \@supervisordesignation
    \end{flushright}\par}%
    \vspace{0.6em}
  \else
    \clearpage
    \thispagestyle{empty}
    \begin{center}
      \vspace*{1.5em}
      \hrule
      \vspace{0.4em}
      {\large \textbf{Declaration by Supervisor}}
      \vspace{0.4em}
      \hrule
    \end{center}
    \vspace{2em}
    \noindent
    Progress of \textbf{\@author} (Roll No: \textbf{\@authordesignation}) in the project titled \emph{\@title} is satisfactory / unsatisfactory.
    \vspace{4.5em}
    \begin{flushright}
      (\@supervisor) \\
      \@supervisordesignation
    \end{flushright}
  \fi
}

\newcommand{\declarationByStudent}{%
  \if@progressmode
    \hrule
    \vspace{0.55em}
    \begin{center}
      {\normalsize \textbf{Declaration by Student}}
    \end{center}
    \vspace{0.35em}
    {\noindent\small
    I, \textbf{\@author} (Roll No: \textbf{\@authordesignation}), hereby declare that the seminar report titled \emph{\@title} is my own work and it has not been copied from anywhere.
    \vspace{2.1em}
    \begin{flushright}
      (\@author) \\
      Roll No: \@authordesignation
    \end{flushright}\par}%
    \vspace{0.4em}
    \hrule
  \else
    \clearpage
    \thispagestyle{empty}
    \begin{center}
      \vspace*{1.5em}
      \hrule
      \vspace{0.4em}
      {\large \textbf{Declaration by Student}}
      \vspace{0.4em}
      \hrule
    \end{center}
    \vspace{2em}
    \noindent
    I, \textbf{\@author} (Roll No: \textbf{\@authordesignation}), hereby declare that the seminar report titled \emph{\@title} is my own work and it has not been copied from anywhere.
    \vspace{4.5em}
    \begin{flushright}
      (\@author) \\
      Roll No: \@authordesignation
    \end{flushright}
  \fi
}

\newcommand{\startpreamble}{%
  \clearpage
  \normalsize
  \hypersetup{pageanchor=true}%
  \pagenumbering{roman}
  \pagestyle{fancy}
  \fancyhf{}
  \fancyhead[L]{\small\textit{\@title}}
  \fancyhead[C]{%
    \IfFileExists{./Assets/gu_logo.jpg}{%
      \begin{tikzpicture}[remember picture,overlay]
        \node[opacity=0.05] at (current page.center) {\includegraphics[width=0.45\textwidth]{gu_logo.jpg}};
      \end{tikzpicture}%
    }{}%
  }
  \fancyhead[R]{\small\textit{M.Sc.\ CS (3rd Sem) --- \@authordesignation}}
  \fancyfoot[C]{\thepage}
  \renewcommand{\headrulewidth}{0.4pt}
  \renewcommand{\footrulewidth}{0pt}
}

\bibliographystyle{unsrt}
