import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('liveCoding', () => ({
    active: 'inheritance',
    language: 'Laravel',

    // typing state
    displayedCode: '',
    typingSpeed: 18,

    languages: ['Laravel', 'Java', 'C++'],

    codes: {
        inheritance: {
            Laravel: `class User {
    public function login() {
        return "User logged in";
    }
}

class Admin extends User {
    public function accessPanel() {
        return "Admin panel access";
    }
}`,
            Java: `class User {
    void login() {
        System.out.println("User logged in");
    }
}

class Admin extends User {
    void accessPanel() {
        System.out.println("Admin panel access");
    }
}`,
            'C++': `class User {
public:
    void login() {
        cout << "User logged in";
    }
};

class Admin : public User {
public:
    void accessPanel() {
        cout << "Admin panel access";
    }
};`
        },

        encapsulation: {
            Laravel: `class Student {
    private $name;

    public function setName($n) {
        $this->name = $n;
    }

    public function getName() {
        return $this->name;
    }
}`,
            Java: `class Student {
    private String name;

    public void setName(String n) {
        name = n;
    }

    public String getName() {
        return name;
    }
}`,
            'C++': `class Student {
private:
    string name;

public:
    void setName(string n) {
        name = n;
    }

    string getName() {
        return name;
    }
};`
        },

        polymorphism: {
            Laravel: `class Shape {
    public function draw() {
        return "Drawing shape";
    }
}

class Circle extends Shape {
    public function draw() {
        return "Drawing circle";
    }
}`,
            Java: `class Shape {
    void draw() {
        System.out.println("Drawing shape");
    }
}

class Circle extends Shape {
    void draw() {
        System.out.println("Drawing circle");
    }
}`,
            'C++': `class Shape {
public:
    virtual void draw() {
        cout << "Drawing shape";
    }
};

class Circle : public Shape {
public:
    void draw() {
        cout << "Drawing circle";
    }
};`
        }
    },

    descriptions: {
        inheritance:
            'Inheritance allows child classes to reuse and extend parent class behavior.',
        encapsulation:
            'Encapsulation secures data by controlling access via methods.',
        polymorphism:
            'Polymorphism enables one interface to behave differently at runtime.'
    },

    // 🔥 typing animation logic
    typeCode() {
        this.displayedCode = '';
        const fullCode = this.codes[this.active][this.language];
        let index = 0;

        const timer = setInterval(() => {
            this.displayedCode += fullCode[index];
            index++;

            if (index >= fullCode.length) {
                clearInterval(timer);
            }
        }, this.typingSpeed);
    },

    // auto run + re-run on change
    init() {
        this.typeCode();

        this.$watch('active', () => this.typeCode());
        this.$watch('language', () => this.typeCode());
    }
}));

Alpine.start();
