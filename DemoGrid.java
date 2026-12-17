import javax.swing.*;
import java.awt.*;

class DemoGrid {
    public DemoGrid() {
        JFrame f = new JFrame();
        JButton b1 = new JButton("ONE");
        JButton b2 = new JButton("TWO");
        JButton b3 = new JButton("THREE");
        JButton b4 = new JButton("FOUR");
        JButton b5 = new JButton("FIVE");
        JButton b6 = new JButton("SIX");
        JButton b7 = new JButton("SEVEN");
        JButton b8 = new JButton("EIGHT");
        f.add(b1);
        f.add(b2);
        f.add(b3);
        f.add(b4);
        f.add(b5);
        f.add(b6);
        f.add(b7);
        f.add(b8);
        GridLayout gl = new GridLayout(3, 3);
        f.setSize(350, 450);
        f.setVisible(true);
        f.setLayout(gl);
    }

    public static void main(String[] args) {
        new DemoGrid();
    }
}
